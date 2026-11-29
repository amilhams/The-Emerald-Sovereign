<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Reschedule;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RescheduleService
{
    /**
     * Memeriksa apakah booking memenuhi syarat untuk reschedule.
     * Syarat:
     * - Status booking confirmed/paid
     * - Belum pernah reschedule (maksimal 1x)
     * - Paling lambat H-5 sebelum check-in (cut-off 00:00 hari kalender)
     */
    public function canReschedule(Booking $booking): array
    {
        if (!$booking->isConfirmed()) {
            return [
                'allowed' => false,
                'message' => 'Hanya reservasi berstatus Confirmed / Paid yang dapat diubah jadwal.',
            ];
        }

        // Cek riwayat reschedule sebelumnya
        $completedRescheduleCount = $booking->reschedules()
            ->whereIn('status', ['approved', 'completed'])
            ->count();

        if ($completedRescheduleCount >= 1) {
            return [
                'allowed' => false,
                'message' => 'Perubahan jadwal hanya diperkenankan 1 (satu) kali per reservasi.',
            ];
        }

        // Cek cut-off H-5
        $today = Carbon::today();
        $checkInDate = Carbon::parse($booking->check_in)->startOfDay();
        $daysBeforeCheckIn = $today->diffInDays($checkInDate, false);

        if ($daysBeforeCheckIn < 5) {
            return [
                'allowed' => false,
                'message' => "Perubahan jadwal paling lambat diajukan H-5 sebelum check-in (tersisa {$daysBeforeCheckIn} hari).",
            ];
        }

        return [
            'allowed'              => true,
            'days_before_check_in' => $daysBeforeCheckIn,
            'message'              => 'Reservasi memenuhi syarat untuk perubahan jadwal.',
        ];
    }

    /**
     * Mengambil range tanggal yang diizinkan untuk check-in baru.
     * Min: Besok (Hari ini + 1)
     * Max: Check-in awal + 30 hari
     */
    public function getAllowedDateRange(Booking $booking): array
    {
        $minDate = Carbon::tomorrow()->toDateString();
        $maxDate = Carbon::parse($booking->check_in)->addDays(30)->toDateString();

        $originalNights = Carbon::parse($booking->check_in)->diffInDays(Carbon::parse($booking->check_out));

        return [
            'min_date'        => $minDate,
            'max_date'        => $maxDate,
            'original_nights' => $originalNights,
        ];
    }

    /**
     * Memeriksa ketersediaan kamar untuk tipe kamar yang sama pada tanggal baru.
     */
    public function checkAvailability(Booking $booking, string $newCheckInDate): array
    {
        $originalCheckIn = Carbon::parse($booking->check_in);
        $originalCheckOut = Carbon::parse($booking->check_out);
        $nights = $originalCheckIn->diffInDays($originalCheckOut);

        $newCheckIn = Carbon::parse($newCheckInDate)->startOfDay();
        $newCheckOut = (clone $newCheckIn)->addDays($nights);

        // Validasi batasan max 30 hari
        $maxDate = (clone $originalCheckIn)->addDays(30);
        if ($newCheckIn->gt($maxDate)) {
            return [
                'available' => false,
                'message'   => 'Tanggal baru melebihi batas maksimal H+30 dari tanggal check-in awal.',
            ];
        }

        if ($newCheckIn->lte(Carbon::today())) {
            return [
                'available' => false,
                'message'   => 'Tanggal check-in baru minimal mulai besok.',
            ];
        }

        // Cari kamar kosong dengan tipe kamar yang sama (room_type_id)
        $roomTypeId = $booking->room->room_type_id ?? null;

        // Ambil ID semua kamar bertipe sama
        $roomIds = Room::when($roomTypeId, function ($q) use ($roomTypeId) {
                return $q->where('room_type_id', $roomTypeId);
            })
            ->pluck('id');

        // Cari kamar yang TIDAK bentrok dengan booking lain yang aktif
        // (Booking yang sedang reschedule ini dikecualikan dari tabrakan)
        $conflictedRoomIds = Booking::whereIn('room_id', $roomIds)
            ->where('id', '!=', $booking->id)
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->where(function ($query) use ($newCheckIn, $newCheckOut) {
                $query->where('check_in', '<', $newCheckOut->toDateString())
                      ->where('check_out', '>', $newCheckIn->toDateString());
            })
            ->pluck('room_id')
            ->toArray();

        $availableRooms = Room::whereIn('id', $roomIds)
            ->whereNotIn('id', $conflictedRoomIds)
            ->get();

        $isAvailable = $availableRooms->isNotEmpty();

        return [
            'available'       => $isAvailable,
            'new_check_in'    => $newCheckIn->toDateString(),
            'new_check_out'   => $newCheckOut->toDateString(),
            'nights'          => $nights,
            'assigned_room'   => $availableRooms->first(),
            'message'         => $isAvailable
                ? "Kamar tersedia pada tanggal yang dipilih ({$nights} Malam: " . $newCheckIn->translatedFormat('d M') . ' - ' . $newCheckOut->translatedFormat('d M Y') . ').'
                : 'Maaf, semua unit untuk tipe kamar ini sudah penuh pada tanggal tersebut.',
        ];
    }

    /**
     * Memproses reschedule otomatis dan langsung memperbarui jadwal booking.
     */
    public function applyReschedule(Booking $booking, string $newCheckInDate, ?string $reason = null): array
    {
        $can = $this->canReschedule($booking);
        if (!$can['allowed']) {
            throw new \Exception($can['message']);
        }

        $check = $this->checkAvailability($booking, $newCheckInDate);
        if (!$check['available']) {
            throw new \Exception($check['message']);
        }

        return DB::transaction(function () use ($booking, $check, $reason) {
            $assignedRoom = $check['assigned_room'];

            // 1. Catat di tabel reschedules
            $reschedule = Reschedule::create([
                'booking_id'       => $booking->id,
                'old_check_in'     => $booking->check_in,
                'old_check_out'    => $booking->check_out,
                'new_check_in'     => $check['new_check_in'],
                'new_check_out'    => $check['new_check_out'],
                'status'           => 'completed', // Otomatis terjadwal
                'decision_reason'  => $reason ?? 'Reschedule otomatis disetujui sistem (kamar tersedia)',
                'requested_at'     => now(),
            ]);

            // 2. Update tanggal booking & room_id bila ada alokasi kamar baru
            $booking->update([
                'check_in'  => $check['new_check_in'],
                'check_out' => $check['new_check_out'],
                'room_id'   => $assignedRoom ? $assignedRoom->id : $booking->room_id,
            ]);

            return [
                'reschedule' => $reschedule,
                'booking'    => $booking->fresh(),
            ];
        });
    }
}

