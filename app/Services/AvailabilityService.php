<?php

namespace App\Services;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AvailabilityService
{
    /**
     * Cari unit kamar yang tersedia untuk tipe kamar tertentu
     * pada rentang tanggal yang diminta.
     *
     * Menggunakan aturan interval [check_in, check_out):
     * check_out bukan malam yang ditempati, sehingga booking A check_out = booking B check_in
     * dianggap TIDAK bentrok (tamu bisa check-in setelah tamu lain check-out).
     *
     * @param  int    $roomTypeId
     * @param  string $checkIn   format Y-m-d
     * @param  string $checkOut  format Y-m-d
     * @param  int    $guestCount jumlah tamu (validasi kapasitas)
     * @return Collection<Room>  unit yang tersedia
     */
    public function findAvailableRooms(int $roomTypeId, string $checkIn, string $checkOut, int $guestCount = 1): Collection
    {
        $roomType = RoomType::findOrFail($roomTypeId);

        // Validasi kapasitas
        if ($guestCount > $roomType->capacity) {
            return collect();
        }

        // Subquery: room_id yang sudah di-booking dan overlap dengan tanggal yang diminta
        $bookedRoomIds = DB::table('bookings')
            ->whereIn('status', \App\Models\Booking::ACTIVE_STATUSES)
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->pluck('room_id');

        return Room::where('room_type_id', $roomTypeId)
            ->where('status', 'available')
            ->whereNotIn('id', $bookedRoomIds)
            ->get();
    }

    /**
     * Cari unit kamar tersedia dari SEMUA tipe untuk tampilan halaman pilih kamar.
     *
     * @param  string $checkIn
     * @param  string $checkOut
     * @param  int    $guestCount
     * @return Collection<RoomType>  tipe kamar beserta jumlah unit yang tersedia
     */
    public function getAvailableRoomTypes(string $checkIn, string $checkOut, int $guestCount = 1): Collection
    {
        $bookedRoomIds = DB::table('bookings')
            ->whereIn('status', \App\Models\Booking::ACTIVE_STATUSES)
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->pluck('room_id');

        return RoomType::where('capacity', '>=', $guestCount)
            ->withCount(['rooms as available_units' => function ($query) use ($bookedRoomIds) {
                $query->where('status', 'available')
                      ->whereNotIn('id', $bookedRoomIds);
            }])
            ->having('available_units', '>', 0)
            ->get();
    }

    /**
     * Cek ketersediaan unit spesifik — dipakai saat approval reschedule
     * dengan database locking untuk mencegah race condition.
     *
     * HARUS dipanggil dalam DB::transaction().
     *
     * @param  int    $roomId
     * @param  string $checkIn
     * @param  string $checkOut
     * @param  int|null $excludeBookingId  abaikan booking tertentu (reschedule)
     * @return bool
     */
    public function checkRoomAvailabilityWithLock(int $roomId, string $checkIn, string $checkOut, ?int $excludeBookingId = null): bool
    {
        $room = Room::lockForUpdate()->findOrFail($roomId);

        return $room->isAvailableForDates($checkIn, $checkOut, $excludeBookingId);
    }

    /**
     * Validasi rentang tanggal.
     *
     * @throws \InvalidArgumentException
     */
    public function validateDateRange(string $checkIn, string $checkOut): void
    {
        $in  = \Carbon\Carbon::parse($checkIn);
        $out = \Carbon\Carbon::parse($checkOut);

        if ($in->isPast() && !$in->isToday()) {
            throw new \InvalidArgumentException('Tanggal check-in tidak boleh di masa lalu.');
        }

        if ($out->lte($in)) {
            throw new \InvalidArgumentException('Tanggal check-out harus setelah check-in.');
        }

        if ($in->diffInDays($out) > 365) {
            throw new \InvalidArgumentException('Durasi menginap tidak boleh melebihi 365 hari.');
        }
    }
}

