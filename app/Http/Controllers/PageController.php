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

        // Mengambil semua tipe kamar beserta relasi rooms
        $roomTypes = RoomType::with(['rooms' => function ($q) {
            $q->where('status', 'available');
        }])->get();

        // Cari unit kamar fisik yang ter-booking pada rentang tanggal checkin - checkout
        $bookedRoomIds = Booking::whereIn('status', Booking::ACTIVE_STATUSES)
            ->where('check_in', '<', $checkOutParsed)
            ->where('check_out', '>', $checkInParsed)
            ->pluck('room_id')
            ->toArray();

        // Format data rooms untuk view select_room (berbasis RoomType)
        $rooms = $roomTypes->map(function ($type) use ($bookedRoomIds) {
            $totalUnits = $type->rooms->count();
            
            // Cari unit kamar pertama yang tersedia untuk tipe ini
            $availableUnit = $type->rooms->first(function ($r) use ($bookedRoomIds) {
                return !in_array($r->id, $bookedRoomIds);
            });

            $occupiedCount = $type->rooms->filter(function ($r) use ($bookedRoomIds) {
                return in_array($r->id, $bookedRoomIds);
            })->count();

            $availableStock = max(0, $totalUnits - $occupiedCount);

            return (object) [
                'id'              => $type->id, // Menggunakan room_type_id sebagai ID pilihan
                'room_type_id'    => $type->id,
                'name'            => $type->name,
                'price'           => $type->base_price,
                'capacity'        => $type->capacity,
                'image_url'       => $type->image_url ?? '/images/the-emerald-sovereign-riverside-villa.jpg',
                'stock'           => $totalUnits,
                'available_stock' => $availableStock,
            ];
        });

        // Kalender ketersediaan per tipe kamar
        // dailyUsage[room_type_id][dateStr] = jumlah unit kamar dari tipe ini yang ter-booking pada tanggal tersebut
        $activeBookings = Booking::with('room')
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->get();

        $dailyUsage = [];
        foreach ($activeBookings as $b) {
            if (!$b->room) continue;
            $typeId = $b->room->room_type_id;
            $start = Carbon::parse($b->check_in);
            $end = Carbon::parse($b->check_out);

            for ($d = $start->copy(); $d->lt($end); $d->addDay()) {
                $dateStr = $d->format('Y-m-d');
                if (!isset($dailyUsage[$typeId][$dateStr])) {
                    $dailyUsage[$typeId][$dateStr] = 0;
                }
                $dailyUsage[$typeId][$dateStr]++;
            }
        }

        // Tanggal yang sudah full-booked untuk tiap room_type
        $bookedDatesPerRoom = [];
        foreach ($rooms as $r) {
            $bookedDatesPerRoom[$r->id] = [];
            if (isset($dailyUsage[$r->id])) {
                foreach ($dailyUsage[$r->id] as $dateStr => $usage) {
                    if ($usage >= $r->stock) {
                        $bookedDatesPerRoom[$r->id][] = $dateStr;
                    }
                }
            }
        }

        return view('user.select_room', compact('rooms', 'checkin', 'checkout', 'bookedDatesPerRoom', 'dailyUsage'));
    }
}
