<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Guest;
use App\Models\Payment;
use App\Services\MidtransService;
use App\Services\AvailabilityService;
use App\Services\EmailNotificationService;
use App\Mail\BookingConfirmationMail;

class BookingController extends Controller
{
    public function __construct(
        protected MidtransService          $midtransService,
        protected AvailabilityService      $availabilityService,
        protected EmailNotificationService $emailService,
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Halaman Form Booking
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $roomId   = $request->query('room_id'); // Dapat berupa room_id atau room_type_id
        $checkin  = $request->query('checkin');
        $checkout = $request->query('checkout');

        if (!$roomId || !$checkin || !$checkout) {
            return redirect()->route('rooms.index')->with('error', 'Silakan pilih kamar dan tanggal terlebih dahulu.');
        }

        // Validasi format tanggal
        try {
            $this->availabilityService->validateDateRange($checkin, $checkout);
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('rooms.index', ['checkin' => $checkin, 'checkout' => $checkout])->with('error', $e->getMessage());
        }

        $checkInParsed  = \Carbon\Carbon::parse($checkin)->format('Y-m-d');
        $checkOutParsed = \Carbon\Carbon::parse($checkout)->format('Y-m-d');

        // Cari RoomType atau Room
        $roomType = RoomType::find($roomId);
        if (!$roomType) {
            $room = Room::with('roomType')->find($roomId);
            $roomType = $room ? $room->roomType : null;
        }

        if (!$roomType) {
            return redirect()->route('rooms.index')->with('error', 'Tipe kamar tidak ditemukan.');
        }

        // Cek ketersediaan unit kamar fisik yang kosong untuk rentang tanggal ini
        $availableRooms = $this->availabilityService->findAvailableRooms(
            $roomType->id,
            $checkInParsed,
            $checkOutParsed,
            1
        );

        if ($availableRooms->isEmpty()) {
            return redirect()->route('rooms.index', ['checkin' => $checkin, 'checkout' => $checkout])
                ->with('error', "Maaf, seluruh unit untuk tipe kamar '{$roomType->name}' sudah penuh pada tanggal yang Anda pilih. Silakan pilih tipe kamar atau tanggal lainnya.");
        }

        // Ambil salah satu unit kamar fisik yang tersedia
        $room = $availableRooms->first();

        $checkinDate  = \Carbon\Carbon::parse($checkin);
        $checkoutDate = \Carbon\Carbon::parse($checkout);
        $nights       = max(1, $checkinDate->diffInDays($checkoutDate));

        // Harga dihitung dari server, bukan dari input browser
        $basePrice  = $roomType->base_price;
        $subtotal   = $basePrice * $nights;
        $tax        = $subtotal * 0.10;
        $totalPrice = $subtotal + $tax;

        return view('user.booking', compact('room', 'checkin', 'checkout', 'nights', 'subtotal', 'tax', 'totalPrice'));
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Booking & Data Guest
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'room_id'    => 'required|exists:rooms,id',
            'checkin'    => 'required|date|after_or_equal:today',
            'checkout'   => 'required|date|after:checkin',
            'first_name' => 'required|string|max:100',
            'last_name'  => 'nullable|string|max:100',
            'email'      => 'required|email|max:255',
            'phone'      => 'nullable|string|max:20',
        ]);

        $checkIn  = \Carbon\Carbon::parse($request->input('checkin'))->format('Y-m-d');
        $checkOut = \Carbon\Carbon::parse($request->input('checkout'))->format('Y-m-d');
        $room     = Room::with('roomType')->findOrFail($request->input('room_id'));

        // Cek ketersediaan ulang di server (double-booking protection)
        $available = $this->availabilityService->findAvailableRooms(
            $room->room_type_id,
            $checkIn,
            $checkOut,
            1
        );

        if ($available->isEmpty()) {
            return back()->with('error', 'Maaf, semua unit untuk tipe kamar ini sudah penuh pada tanggal yang Anda pilih. Silakan pilih kamar atau tanggal lain.');
        }

        // Jika unit yang dipilih sebelumnya ternyata sudah terpakai, alokasikan unit lain yang masih kosong dari tipe yang sama
        if (!$available->contains('id', $room->id)) {
            $room = $available->first();
        }

        // Hitung harga resmi di server
        $nights     = max(1, \Carbon\Carbon::parse($checkIn)->diffInDays(\Carbon\Carbon::parse($checkOut)));
        $basePrice  = $room->roomType->base_price;
        $subtotal   = $basePrice * $nights;
        $tax        = $subtotal * 0.10;
        $totalPrice = round($subtotal + $tax, 2);

        $fullName = trim($request->input('first_name') . ' ' . $request->input('last_name', ''));
        $email    = strtolower(trim($request->input('email')));
        $phone    = $request->input('phone');

        try {
            $booking = DB::transaction(function () use ($room, $checkIn, $checkOut, $totalPrice, $fullName, $email, $phone) {
                // 1. Simpan atau perbarui data di tabel guests (berdasarkan email)
                $guest = Guest::updateOrCreate(
                    ['email' => $email],
                    [
                        'full_name' => $fullName,
                        'telephone' => $phone,
                    ]
                );

                // 2. Simpan record booking dengan relasi guest_id
                $booking = Booking::create([
                    'booking_code' => 'ESH-' . strtoupper(Str::random(7)),
                    'room_id'      => $room->id,
                    'guest_id'     => $guest->id,
                    'guest_name'   => $fullName,
                    'guest_email'  => $email,
                    'guest_phone'  => $phone,
                    'check_in'     => $checkIn,
                    'check_out'    => $checkOut,
                    'total_price'  => $totalPrice,
                    'status'       => Booking::STATUS_PENDING,
                    'expires_at'   => now()->addHours(24),
                ]);

                // 3. Buat Payment record + generate Snap Token Midtrans
                $this->midtransService->createPaymentForBooking($booking);

                return $booking;
            });

            // Kirim email konfirmasi reservasi (aman dengan error handling terpusat)
            $this->emailService->send(
                $booking->load(['room.roomType', 'guest']),
                'booking_created',
                new BookingConfirmationMail($booking)
            );

            return redirect()->route('booking.status', ['code' => $booking->booking_code]);

        } catch (\Exception $e) {
            Log::error('BookingController: Gagal membuat booking', [
                'error' => $e->getMessage(),
                'room'  => $room->id,
            ]);

            return back()->with('error', 'Terjadi kesalahan saat memproses booking. Silakan coba lagi.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Status Booking
    |--------------------------------------------------------------------------
    */

    public function status($code = null)
    {
        if (!$code) {
            return view('user.status');
        }

        $booking = Booking::where('booking_code', $code)->firstOrFail();

        // Tandai sebagai expired jika waktu bayar habis
        if ($booking->isExpired() && $booking->status === Booking::STATUS_PENDING) {
            $booking->status = Booking::STATUS_EXPIRED;
            $booking->save();
        }

        $snapToken   = null;
        $latestPayment = $booking->latestPayment;

        if ($booking->status === Booking::STATUS_PENDING && $latestPayment) {
            try {
                $snapToken = $this->midtransService->getOrCreateSnapToken($latestPayment);
            } catch (\Exception $e) {
                Log::error('BookingController: Gagal mendapatkan Snap Token', [
                    'booking_code' => $code,
                    'error'        => $e->getMessage(),
                ]);
            }
        }

        return view('user.status', compact('booking', 'snapToken', 'latestPayment'));
    }

    /*
    |--------------------------------------------------------------------------
    | Cek Status (AJAX Polling)
    |--------------------------------------------------------------------------
    */

    public function checkStatus($code)
    {
        $booking = Booking::where('booking_code', $code)->first();

        if (!$booking) {
            return response()->json(['status' => 'NOT_FOUND'], 404);
        }

        $latestPayment = $booking->latestPayment;

        return response()->json([
            'booking_code'   => $booking->booking_code,
            'status'         => $booking->status,
            'is_paid'        => $booking->isPaid(),
            'is_expired'     => $booking->isExpired(),
            'has_snap_token' => $latestPayment && !empty($latestPayment->snap_token),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Reset Payment
    |--------------------------------------------------------------------------
    */

    public function resetPayment(Request $request, $code)
    {
        $booking = Booking::where('booking_code', $code)->firstOrFail();

        if ($booking->status !== Booking::STATUS_PENDING || $booking->isExpired()) {
            return redirect()->route('booking.status', ['code' => $code])
                ->with('error', 'Tidak dapat mereset pembayaran untuk booking ini.');
        }

        try {
            $this->midtransService->createPaymentForBooking($booking);

            return redirect()->route('booking.status', ['code' => $code])
                ->with('info', 'Silakan pilih metode pembayaran baru.');

        } catch (\Exception $e) {
            Log::error('BookingController: Gagal reset payment', [
                'booking_code' => $code,
                'error'        => $e->getMessage(),
            ]);

            return redirect()->route('booking.status', ['code' => $code])
                ->with('error', 'Gagal mereset pembayaran. Silakan coba lagi.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Invoice & Receipt
    |--------------------------------------------------------------------------
    */

    public function invoice($code)
    {
        $booking = Booking::where('booking_code', $code)
            ->with(['room.roomType', 'invoices'])
            ->firstOrFail();

        return view('user.invoice', compact('booking'));
    }

    public function receipt($code)
    {
        $booking = Booking::where('booking_code', $code)
            ->with(['room.roomType', 'successfulPayment'])
            ->firstOrFail();

        if (!$booking->isPaid()) {
            return redirect()->route('booking.status', ['code' => $code])
                ->with('error', 'Kuitansi hanya tersedia setelah pembayaran terverifikasi.');
        }

        return view('user.receipt', compact('booking'));
    }

    /*
    |--------------------------------------------------------------------------
    | Halaman Redirect dari Midtrans
    |--------------------------------------------------------------------------
    */

    public function paymentFinish(Request $request)
    {
        $orderId = $request->query('order_id');
        $payment = Payment::where('order_id', $orderId)->with('booking')->first();
        $booking = $payment?->booking;

        return view('user.payment_result', [
            'type'    => 'finish',
            'booking' => $booking,
            'message' => 'Pembayaran sedang diproses. Status akan diperbarui otomatis.',
        ]);
    }

    public function paymentUnfinish(Request $request)
    {
        $orderId = $request->query('order_id');
        $payment = Payment::where('order_id', $orderId)->with('booking')->first();
        $booking = $payment?->booking;

        return view('user.payment_result', [
            'type'    => 'unfinish',
            'booking' => $booking,
            'message' => 'Pembayaran belum selesai. Silakan selesaikan pembayaran Anda.',
        ]);
    }

    public function paymentError(Request $request)
    {
        $orderId = $request->query('order_id');
        $payment = Payment::where('order_id', $orderId)->with('booking')->first();
        $booking = $payment?->booking;

        return view('user.payment_result', [
            'type'    => 'error',
            'booking' => $booking,
            'message' => 'Terjadi kesalahan saat proses pembayaran. Silakan coba lagi.',
        ]);
    }
}
