<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\ReservationActionController;
use App\Http\Controllers\OperationsAdminController;

/*
|--------------------------------------------------------------------------
| Public Routes — Halaman informasi hotel
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/rooms', [PageController::class, 'rooms'])->name('rooms.index');

Route::get('/sitemap.xml', function () {
    $lastmod = now()->toW3cString();

    $urls = [
        [
            'loc' => url('/'),
            'lastmod' => $lastmod,
            'changefreq' => 'daily',
            'priority' => '1.0',
            'images' => [
                ['loc' => asset('images/canopy.jpg'), 'title' => 'The Emerald Sovereign — Luxury Sanctuary Hotel'],
                ['loc' => asset('images/riverside.jpg'), 'title' => 'The Emerald Sovereign — Riverside View'],
            ],
        ],
        [
            'loc' => url('/rooms'),
            'lastmod' => $lastmod,
            'changefreq' => 'daily',
            'priority' => '0.9',
            'images' => [
                ['loc' => asset('images/gallery_1.jpg'), 'title' => 'Curated Suites & Private Villas'],
                ['loc' => asset('images/gallery_2.jpg'), 'title' => 'Luxury Hotel Room Interior'],
            ],
        ],
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
    $xml .= '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
    foreach ($urls as $u) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
        $xml .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
        $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
        $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
        foreach ($u['images'] as $img) {
            $xml .= "    <image:image>\n";
            $xml .= '      <image:loc>' . htmlspecialchars($img['loc'], ENT_XML1, 'UTF-8') . "</image:loc>\n";
            $xml .= '      <image:title>' . htmlspecialchars($img['title'], ENT_XML1, 'UTF-8') . "</image:title>\n";
            $xml .= "    </image:image>\n";
        }
        $xml .= "  </url>\n";
    }
    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml');
})->name('sitemap');

/*
|--------------------------------------------------------------------------
| Customer Routes — Booking & Status
|--------------------------------------------------------------------------
*/
Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// Status: rate-limit 60 request/menit per IP untuk mencegah brute force kode booking
Route::get('/booking/status/{code?}', [BookingController::class, 'status'])
    ->name('booking.status')
    ->middleware('throttle:60,1');

// AJAX polling status (dipanggil dari JavaScript di halaman status)
Route::get('/booking/check-status/{code}', [BookingController::class, 'checkStatus'])
    ->name('booking.check_status')
    ->middleware('throttle:120,1');

// Invoice & Receipt
Route::get('/booking/invoice/{code}', [BookingController::class, 'invoice'])->name('booking.invoice');
Route::get('/booking/receipt/{code}', [BookingController::class, 'receipt'])->name('booking.receipt');

// Reset/ganti metode pembayaran (buat payment attempt baru)
Route::post('/booking/reset-payment/{code}', [BookingController::class, 'resetPayment'])
    ->name('booking.reset_payment');

// Pembatalan & Refund
Route::get('/booking/cancel/{code}', [ReservationActionController::class, 'showCancellation'])
    ->name('booking.cancellation.show');
Route::post('/booking/cancel/{code}', [ReservationActionController::class, 'submitCancellation'])
    ->name('booking.cancellation.submit');

// Perubahan Jadwal (Reschedule)
Route::get('/booking/reschedule/{code}', [ReservationActionController::class, 'showReschedule'])
    ->name('booking.reschedule.show');
Route::get('/booking/reschedule/{code}/check', [ReservationActionController::class, 'checkRescheduleAvailability'])
    ->name('booking.reschedule.check');
Route::post('/booking/reschedule/{code}', [ReservationActionController::class, 'submitReschedule'])
    ->name('booking.reschedule.submit');

/*
|--------------------------------------------------------------------------
| Midtrans Redirect Pages
|
| PENTING: halaman ini HANYA untuk UX/navigasi setelah customer selesai
| di halaman Midtrans. BUKAN konfirmasi pembayaran.
| Konfirmasi resmi HANYA dari webhook server-to-server di bawah.
|--------------------------------------------------------------------------
*/
Route::get('/payment/finish',   [BookingController::class, 'paymentFinish'])->name('payment.finish');
Route::get('/payment/unfinish', [BookingController::class, 'paymentUnfinish'])->name('payment.unfinish');
Route::get('/payment/error',    [BookingController::class, 'paymentError'])->name('payment.error');

/*
|--------------------------------------------------------------------------
| Midtrans Webhook — Server-to-server callback
|
| DIKECUALIKAN dari CSRF middleware (lihat VerifyCsrfToken.php).
| Keamanan: signature key SHA512 diverifikasi di MidtransService.
|--------------------------------------------------------------------------
*/
Route::post('/midtrans/callback', [MidtransWebhookController::class, 'handle'])
    ->name('midtrans.callback')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

/*
|--------------------------------------------------------------------------
| Cron Job Webhook — Untuk pembersihan booking expired (dipanggil cron-job.org)
|--------------------------------------------------------------------------
*/
Route::get('/cron/booking-cleanup/{secret}', function ($secret) {
    if ($secret !== env('CRON_SECRET_TOKEN', 'kunci-hotel-rahasia-2026')) {
        abort(403, 'Unauthorized');
    }

    try {
        \Illuminate\Support\Facades\Artisan::call('booking:cleanup');
        return response()->json([
            'status'  => 'success',
            'message' => 'Booking cleanup executed successfully',
            'output'  => \Illuminate\Support\Facades\Artisan::output(),
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status'  => 'error',
            'message' => $e->getMessage(),
        ], 500);
    }
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));
    Route::get('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/login', [AdminController::class, 'authenticate'])->name('admin.authenticate');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth')->group(function () {
        // Dashboard & Reservasi
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/reservations', [AdminController::class, 'reservations'])->name('admin.reservations');
        Route::get('/reservations/{id}', [AdminController::class, 'showReservation'])->name('admin.reservation.show');

        // Check-in / Check-out
        Route::post('/reservations/{id}/check-in', [AdminController::class, 'checkIn'])->name('admin.checkin');
        Route::post('/reservations/{id}/check-out', [AdminController::class, 'checkOut'])->name('admin.checkout');

        // Rooms (CRUD)
        Route::get('/rooms', [AdminController::class, 'rooms'])->name('admin.rooms');
        Route::post('/rooms', [AdminController::class, 'storeRoom'])->name('admin.store_room');
        Route::put('/rooms/{id}', [AdminController::class, 'updateRoom'])->name('admin.update_room');
        Route::delete('/rooms/{id}', [AdminController::class, 'destroyRoom'])->name('admin.destroy_room');

        // Payments (view only — konfirmasi dari Midtrans webhook)
        Route::get('/payments', [AdminController::class, 'payments'])->name('admin.payments');

        // Cancellations
        Route::get('/cancellations', [OperationsAdminController::class, 'cancellations'])->name('admin.cancellations');
        Route::post('/cancellations/{id}/approve', [OperationsAdminController::class, 'approveCancellation'])->name('admin.cancellation.approve');

        // Reschedules (Audit Log)
        Route::get('/reschedules', [OperationsAdminController::class, 'reschedules'])->name('admin.reschedules');

        // Email Logs (Riwayat Pengiriman Email)
        Route::get('/email-logs', [OperationsAdminController::class, 'emailLogs'])->name('admin.email_logs');

        // Refunds
        Route::get('/refunds', [OperationsAdminController::class, 'refunds'])->name('admin.refunds');
        Route::post('/refunds/{id}/approve', [OperationsAdminController::class, 'approveRefund'])->name('admin.refund.approve');
        Route::post('/refunds/{id}/reject', [OperationsAdminController::class, 'rejectRefund'])->name('admin.refund.reject');
    });
});

// ==========================================
// Receptionist Portal Routes
// ==========================================
Route::prefix('receptionist')->middleware('auth')->group(function () {
    Route::get('/', fn() => redirect()->route('receptionist.dashboard'));
    Route::get('/dashboard', [\App\Http\Controllers\ReceptionistController::class, 'dashboard'])->name('receptionist.dashboard');
    Route::get('/reservations', [\App\Http\Controllers\ReceptionistController::class, 'reservations'])->name('receptionist.reservations');
    Route::get('/reservations/{id}', [\App\Http\Controllers\ReceptionistController::class, 'showReservation'])->name('receptionist.reservation.show');
    Route::post('/reservations/{id}/check-in', [\App\Http\Controllers\ReceptionistController::class, 'checkIn'])->name('receptionist.checkin');
    Route::post('/reservations/{id}/check-out', [\App\Http\Controllers\ReceptionistController::class, 'checkOut'])->name('receptionist.checkout');
    Route::get('/rooms', [\App\Http\Controllers\ReceptionistController::class, 'rooms'])->name('receptionist.rooms');
    Route::get('/cancellations', [\App\Http\Controllers\ReceptionistController::class, 'cancellations'])->name('receptionist.cancellations');
    Route::get('/reschedules', [\App\Http\Controllers\ReceptionistController::class, 'reschedules'])->name('receptionist.reschedules');
});
