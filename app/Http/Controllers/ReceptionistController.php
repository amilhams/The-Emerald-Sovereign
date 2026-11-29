<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Cancellation;
use App\Models\Reschedule;
use App\Models\StayRecord;
use App\Services\CancellationService;
use App\Services\EmailNotificationService;
use App\Mail\CancellationApprovedMail;
use Illuminate\Support\Facades\Auth;

class ReceptionistController extends Controller
{
    public function __construct(
        protected CancellationService      $cancellationService,
        protected EmailNotificationService $emailService,
    ) {}

    /**
     * Dashboard Resepsionis
     */
    public function dashboard()
    {
        // Auto update status yang sudah lewat check out
        Booking::where('status', 'confirmed')
            ->where('check_out', '<=', now()->format('Y-m-d'))
            ->update(['status' => 'checked_out']);

        $bookings = Booking::with(['room.roomType', 'guest'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $totalRevenue = Booking::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])->sum('total_price');
        $pendingVerifications = Booking::where('status', 'pending_payment')->count();
        
        // Total unit kamar fisik
        $totalRooms = Room::count();
        $occupancyRate = $totalRooms > 0 
            ? min(100, round((Booking::whereIn('status', ['confirmed', 'checked_in'])->count() / $totalRooms) * 100)) 
            : 0;

        return view('receptionist.dashboard', compact('bookings', 'totalRevenue', 'pendingVerifications', 'occupancyRate'));
    }

    /**
     * Daftar Reservasi
     */
    public function reservations(Request $request)
    {
        $query = Booking::with(['room.roomType', 'guest', 'payments', 'stayRecord'])
            ->orderBy('created_at', 'desc');

        // Pencarian berdasarkan kode booking atau nama/email tamu
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhere('guest_name', 'like', "%{$search}%")
                  ->orWhere('guest_email', 'like', "%{$search}%");
            });
        }

        // Filter status reservasi
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(15)->withQueryString();

        $totalRevenue = Booking::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])->sum('total_price');
        $pendingVerifications = Booking::where('status', 'pending_payment')->count();
        $totalRooms = Room::count();
        $occupancyRate = $totalRooms > 0 ? min(100, round((Booking::whereIn('status', ['confirmed', 'checked_in'])->count() / $totalRooms) * 100)) : 0;

        return view('receptionist.reservations', compact('bookings', 'totalRevenue', 'pendingVerifications', 'occupancyRate'));
    }

    /**
     * Detail Reservasi
     */
    public function showReservation($id)
    {
        $booking = Booking::with([
            'room.roomType',
            'guest',
            'payments' => fn($q) => $q->orderBy('created_at', 'desc'),
            'cancellations.decidedBy',
            'reschedules',
            'stayRecord.checkInAdmin',
            'stayRecord.checkOutAdmin'
        ])->findOrFail($id);

        return view('receptionist.reservations_show', compact('booking'));
    }

    /**
     * Check-In oleh Resepsionis
     */
    public function checkIn(Request $request, $id)
    {
        $booking = Booking::with(['room', 'payments'])->findOrFail($id);

        if (!$booking->isConfirmed()) {
            return back()->with('error', 'Hanya reservasi yang sudah berstatus Terkonfirmasi (Confirmed) yang dapat di-check in.');
        }

        $hasPaid = $booking->payments()->where('internal_status', 'paid')->exists() || in_array($booking->status, Booking::PAID_STATUSES);
        if (!$hasPaid) {
            return back()->with('error', 'Check-in ditolak: Pembayaran tamu belum terkonfirmasi/lunas.');
        }

        $existingStay = StayRecord::where('booking_id', $booking->id)->first();
        if ($existingStay && $existingStay->isCheckedIn()) {
            return back()->with('error', 'Tamu ini sudah tercatat Checked-In sebelumnya.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($booking, $request) {
            $booking->status = Booking::STATUS_CHECKED_IN;
            $booking->save();

            StayRecord::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'check_in_admin_id' => Auth::id() ?? 1,
                    'check_in_time'     => now(),
                    'stay_status'       => 'checked_in',
                    'notes'             => $request->input('notes'),
                ]
            );

            if ($booking->room) {
                $booking->room->update(['status' => 'occupied']);
            }
        });

        return back()->with('success', "Check-in berhasil dicatat untuk reservasi #{$booking->booking_code}!");
    }

    /**
     * Check-Out oleh Resepsionis
     */
    public function checkOut(Request $request, $id)
    {
        $booking = Booking::with(['room', 'stayRecord'])->findOrFail($id);

        if (!$booking->isCheckedIn()) {
            return back()->with('error', 'Hanya reservasi dengan status Checked-In yang dapat di-check out.');
        }

        if ($booking->stayRecord && $booking->stayRecord->isCheckedOut()) {
            return back()->with('error', 'Tamu ini sudah tercatat Checked-Out sebelumnya.');
        }

        $extraCharge = (float) $request->input('extra_charge', 0);
        $conditionNotes = $request->input('room_condition', 'Kondisi kamar baik');
        $notes = $request->input('notes');

        $fullNotes = "Kondisi: {$conditionNotes}";
        if ($extraCharge > 0) {
            $fullNotes .= " | Biaya Tambahan: Rp " . number_format($extraCharge, 0, ',', '.');
        }
        if ($notes) {
            $fullNotes .= " | Catatan: {$notes}";
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($booking, $fullNotes, $extraCharge) {
            $booking->status = Booking::STATUS_CHECKED_OUT;
            if ($extraCharge > 0) {
                $booking->total_price += $extraCharge;
            }
            $booking->save();

            StayRecord::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'check_out_admin_id' => Auth::id() ?? 1,
                    'check_out_time'    => now(),
                    'stay_status'       => 'checked_out',
                    'notes'             => $fullNotes,
                ]
            );

            if ($booking->room) {
                $booking->room->update(['status' => 'available']);
            }
        });

        return back()->with('success', "Check-out berhasil dicatat untuk reservasi #{$booking->booking_code}!");
    }

    /**
     * Room Inventory (Read-Only untuk Resepsionis)
     */
    public function rooms()
    {
        $rooms = Room::with('roomType')->get();
        $totalStock = $rooms->count();
        
        $today = \Carbon\Carbon::now()->format('Y-m-d');
        $activeBookingsToday = 0;
        
        foreach ($rooms as $room) {
            $occupiedToday = Booking::where('room_id', $room->id)
                ->whereIn('status', ['pending_payment', 'confirmed', 'checked_in'])
                ->where('check_in', '<=', $today)
                ->where('check_out', '>', $today)
                ->count();
            
            $upcomingBookings = Booking::where('room_id', $room->id)
                ->whereIn('status', ['pending_payment', 'confirmed'])
                ->where('check_in', '>', $today)
                ->count();

            $room->is_occupied_today = $occupiedToday > 0;
            $room->upcoming_bookings = $upcomingBookings;
            if ($room->is_occupied_today) {
                $activeBookingsToday++;
            }
        }

        $occupancyRate = $totalStock > 0 ? min(100, round(($activeBookingsToday / $totalStock) * 100)) : 0;
        $roomTypes = RoomType::all();
        
        return view('receptionist.rooms', compact('rooms', 'totalStock', 'occupancyRate', 'roomTypes'));
    }

    /**
     * Cancellations List untuk Resepsionis
     */
    public function cancellations()
    {
        $cancellations = Cancellation::with(['booking.room.roomType', 'booking.guest', 'refunds', 'decidedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('receptionist.cancellations', compact('cancellations'));
    }

    /**
     * Approve Pembatalan oleh Resepsionis
     */
    public function approveCancellation(Request $request, $id)
    {
        $cancellation = Cancellation::with(['booking.room.roomType', 'booking.guest', 'refunds'])->findOrFail($id);

        try {
            $updatedCancellation = $this->cancellationService->approveCancellation(
                $cancellation,
                Auth::id() ?? 1,
                $request->input('decision_reason', 'Disetujui oleh Resepsionis')
            );

            // Kirim notifikasi email persetujuan pembatalan
            $this->emailService->send(
                $cancellation->booking,
                'cancellation_update',
                new CancellationApprovedMail($cancellation->booking, $updatedCancellation, $cancellation->refunds->first()),
                null,
                true
            );

            return back()->with('success', "Permohonan pembatalan reservasi #{$cancellation->booking->booking_code} telah disetujui (Success). Kamar telah dilepas.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reschedules Audit Log untuk Resepsionis
     */
    public function reschedules()
    {
        $reschedules = Reschedule::with(['booking.room.roomType', 'booking.guest'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('receptionist.reschedules', compact('reschedules'));
    }
}
