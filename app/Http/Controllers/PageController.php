<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Booking;
use App\Services\AvailabilityService;
use Carbon\Carbon;

class PageController extends Controller
{
    public function __construct(
        protected AvailabilityService $availabilityService
    ) {}

    public function index()
    {
        return view('home');
    }

    public function rooms(Request $request)
    {
        $checkin = $request->input('checkin');
        if (empty($checkin) || (Carbon::parse($checkin)->isPast() && !Carbon::parse($checkin)->isToday())) {
            $checkin = Carbon::today()->toDateString();
        }

        $checkout = $request->input('checkout');
        if (empty($checkout) || Carbon::parse($checkout)->lte(Carbon::parse($checkin))) {
            $checkout = Carbon::parse($checkin)->addDay()->toDateString();
        }

        $checkInParsed = Carbon::parse($checkin)->format('Y-m-d');
        $checkOutParsed = Carbon::parse($checkout)->format('Y-m-d');

        // Mengambil semua tipe kamar
        $roomTypes = RoomType::all();

        // Cari unit yang ter-booking pada rentang tanggal tersebut
        $bookedRoomIds = Booking::whereIn('status', ['pending_payment', 'confirmed', 'checked_in'])
            ->where('check_in', '<', $checkOutParsed)
            ->where('check_out', '>', $checkInParsed)
            ->pluck('room_id')
            ->toArray();

        // Format data rooms untuk view select_room (tiap room type direpresentasikan sebagai 1 pilihan kamar)
        $rooms = $roomTypes->map(function ($type) use ($bookedRoomIds) {
            $totalUnits = Room::where('room_type_id', $type->id)->where('status', 'available')->count();
            
            // Cari unit kamar pertama yang tersedia untuk tipe ini
            $availableUnit = Room::where('room_type_id', $type->id)
                ->where('status', 'available')
                ->whereNotIn('id', $bookedRoomIds)
                ->first();

            $occupiedUnits = Room::where('room_type_id', $type->id)
                ->where('status', 'available')
                ->whereIn('id', $bookedRoomIds)
                ->count();

            $availableStock = max(0, $totalUnits - $occupiedUnits);

            return (object) [
                'id'              => $availableUnit ? $availableUnit->id : (Room::where('room_type_id', $type->id)->value('id') ?? $type->id),
                'room_type_id'    => $type->id,
                'name'            => $type->name,
                'price'           => $type->base_price,
                'capacity'        => $type->capacity,
                'image_url'       => $type->image_url ?? '/images/riverside.jpg',
                'stock'           => $totalUnits,
                'available_stock' => $availableStock,
            ];
        });

        // Kalender ketersediaan
        $bookings = Booking::whereIn('status', ['pending_payment', 'confirmed', 'checked_in'])->get();
        $dailyUsage = [];
        foreach ($bookings as $booking) {
            $start = Carbon::parse($booking->check_in);
            $end = Carbon::parse($booking->check_out);
            for ($d = $start->copy(); $d->lt($end); $d->addDay()) {
                $dateStr = $d->format('Y-m-d');
                if (!isset($dailyUsage[$booking->room_id][$dateStr])) {
                    $dailyUsage[$booking->room_id][$dateStr] = 0;
                }
                $dailyUsage[$booking->room_id][$dateStr]++;
            }
        }

        $bookedDatesPerRoom = [];
        foreach ($rooms as $r) {
            $bookedDatesPerRoom[$r->id] = [];
        }

        return view('user.select_room', compact('rooms', 'checkin', 'checkout', 'bookedDatesPerRoom', 'dailyUsage'));
    }
}
