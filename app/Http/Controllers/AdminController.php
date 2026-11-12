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

    public function reservations()
    {
        $bookings = Booking::with(['room.roomType', 'guest', 'payments', 'stayRecord'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.dashboard_admin', [
            'bookings' => $bookings,
            'totalRevenue' => Booking::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])->sum('total_price'),
            'pendingVerifications' => Booking::where('status', 'pending_payment')->count(),
            'occupancyRate' => Room::count() > 0 ? min(100, round((Booking::whereIn('status', ['confirmed', 'checked_in'])->count() / Room::count()) * 100)) : 0
        ]);
    }

    public function showReservation($id)
    {
        $booking = Booking::with(['room.roomType', 'guest', 'payments', 'cancellations', 'reschedules', 'stayRecord'])
            ->findOrFail($id);

        return view('admin.reservations.show', compact('booking'));
    }

    public function checkIn(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if (!$booking->isConfirmed()) {
            return back()->with('error', 'Hanya reservasi yang sudah terkonfirmasi yang dapat di-check in.');
        }

        $booking->status = Booking::STATUS_CHECKED_IN;
        $booking->save();

        StayRecord::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'check_in_admin_id' => Auth::id(),
                'check_in_time'     => now(),
                'stay_status'       => 'checked_in',
                'notes'             => $request->input('notes'),
            ]
        );

        return back()->with('success', 'Check-in berhasil dicatat.');
    }

    public function checkOut(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if (!$booking->isCheckedIn()) {
            return back()->with('error', 'Hanya reservasi dengan status Checked-In yang dapat di-check out.');
        }

        $booking->status = Booking::STATUS_CHECKED_OUT;
        $booking->save();

        StayRecord::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'check_out_admin_id' => Auth::id(),
                'check_out_time'    => now(),
                'stay_status'       => 'checked_out',
                'notes'             => $request->input('notes'),
            ]
        );

        return back()->with('success', 'Check-out berhasil dicatat.');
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
