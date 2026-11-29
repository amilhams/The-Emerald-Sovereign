<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Payment;
use App\Models\StayRecord;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = [
            'email'    => $request->input('username'), 
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect sesuai role user
            if (Auth::user()->role === 'receptionist') {
                return redirect()->route('receptionist.dashboard');
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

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
        $activeBookings = Booking::whereIn('status', ['confirmed', 'checked_in'])->count();
        $occupancyRate = $totalRooms > 0 ? min(100, round(($activeBookings / $totalRooms) * 100)) : 0;

        return view('admin.dashboard_admin', compact('bookings', 'totalRevenue', 'pendingVerifications', 'occupancyRate'));
    }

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

        return view('admin.reservations', compact('bookings', 'totalRevenue', 'pendingVerifications', 'occupancyRate'));
    }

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

        return view('admin.reservations_show', compact('booking'));
    }

    public function checkIn(Request $request, $id)
    {
        $booking = Booking::with(['room', 'payments'])->findOrFail($id);

        // 1. Validasi status reservasi: harus confirmed
        if (!$booking->isConfirmed()) {
            return back()->with('error', 'Hanya reservasi yang sudah berstatus Terkonfirmasi (Confirmed) yang dapat di-check in.');
        }

        // 2. Validasi pembayaran: harus sudah lunas/terverifikasi
        $hasPaid = $booking->payments()->where('internal_status', 'paid')->exists() || in_array($booking->status, Booking::PAID_STATUSES);
        if (!$hasPaid) {
            return back()->with('error', 'Check-in ditolak: Pembayaran tamu belum terkonfirmasi/lunas.');
        }

        // 3. Cegah check-in ganda
        $existingStay = StayRecord::where('booking_id', $booking->id)->first();
        if ($existingStay && $existingStay->isCheckedIn()) {
            return back()->with('error', 'Tamu ini sudah tercatat Checked-In sebelumnya.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($booking, $request) {
            // Update status booking
            $booking->status = Booking::STATUS_CHECKED_IN;
            $booking->save();

            // Simpan / update stay_record
            StayRecord::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'check_in_admin_id' => Auth::id() ?? 1,
                    'check_in_time'     => now(),
                    'stay_status'       => 'checked_in',
                    'notes'             => $request->input('notes'),
                ]
            );

            // Update status operasional kamar fisik menjadi occupied jika kamar ada
            if ($booking->room) {
                $booking->room->update(['status' => 'occupied']);
            }
        });

        return back()->with('success', "Check-in berhasil dicatat untuk reservasi #{$booking->booking_code}!");
    }

    public function checkOut(Request $request, $id)
    {
        $booking = Booking::with(['room', 'stayRecord'])->findOrFail($id);

        // 1. Validasi: harus checked_in
        if (!$booking->isCheckedIn()) {
            return back()->with('error', 'Hanya reservasi dengan status Checked-In yang dapat di-check out.');
        }

        // 2. Cegah check-out ganda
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
            // Update status booking
            $booking->status = Booking::STATUS_CHECKED_OUT;
            if ($extraCharge > 0) {
                $booking->total_price += $extraCharge;
            }
            $booking->save();

            // Simpan / update stay_record
            StayRecord::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'check_out_admin_id' => Auth::id() ?? 1,
                    'check_out_time'    => now(),
                    'stay_status'       => 'checked_out',
                    'notes'             => $fullNotes,
                ]
            );

            // Kembalikan status kamar fisik menjadi available
            if ($booking->room) {
                $booking->room->update(['status' => 'available']);
            }
        });

        return back()->with('success', "Check-out berhasil dicatat untuk reservasi #{$booking->booking_code}!");
    }

    public function rooms()
    {
        // Load room units dengan relasi roomType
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
        
        return view('admin.rooms', compact('rooms', 'totalStock', 'occupancyRate', 'roomTypes'));
    }

    public function storeRoom(Request $request)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number'  => 'required|string|unique:rooms,room_number',
            'status'       => 'nullable|string',
        ]);

        $room = new Room();
        $room->room_type_id = $request->input('room_type_id');
        $room->room_number  = $request->input('room_number');
        $room->status       = $request->input('status', 'available');
        $room->description  = $request->input('description');
        $room->save();

        return redirect()->route('admin.rooms')->with('success', 'Room unit added successfully.');
    }

    public function updateRoom(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number'  => 'required|string|unique:rooms,room_number,' . $room->id,
            'status'       => 'nullable|string',
        ]);

        $room->room_type_id = $request->input('room_type_id');
        $room->room_number  = $request->input('room_number');
        $room->status       = $request->input('status', 'available');
        $room->description  = $request->input('description');
        $room->save();

        return redirect()->route('admin.rooms')->with('success', 'Room unit updated successfully.');
    }

    public function destroyRoom($id)
    {
        $room = Room::findOrFail($id);

        $activeBooking = Booking::where('room_id', $room->id)
            ->whereIn('status', ['pending_payment', 'confirmed', 'checked_in'])
            ->exists();

        if ($activeBooking) {
            return redirect()->route('admin.rooms')->with('error', 'Tidak dapat menghapus kamar yang sedang memiliki reservasi aktif.');
        }

        $room->delete();

        return redirect()->route('admin.rooms')->with('success', 'Room deleted successfully.');
    }

    public function payments()
    {
        $payments = Payment::with('booking.room.roomType')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.dashboard_admin', [
            'bookings' => Booking::with(['room.roomType'])->orderBy('created_at', 'desc')->get(),
            'totalRevenue' => Booking::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])->sum('total_price'),
            'pendingVerifications' => Booking::where('status', 'pending_payment')->count(),
            'occupancyRate' => Room::count() > 0 ? min(100, round((Booking::whereIn('status', ['confirmed', 'checked_in'])->count() / Room::count()) * 100)) : 0
        ]);
    }
}
