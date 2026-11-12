<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MidtransWebhookController;

/*
|--------------------------------------------------------------------------
| Public Routes — Halaman informasi hotel
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/rooms', [PageController::class, 'rooms'])->name('rooms.index');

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
        // (akan dibuat di Minggu 2 — route placeholder)
        // Route::get('/cancellations', [CancellationAdminController::class, 'index'])->name('admin.cancellations');
        // Route::post('/cancellations/{id}/approve', ...)->name('admin.cancellation.approve');
        // Route::post('/cancellations/{id}/reject', ...)->name('admin.cancellation.reject');

        // Reschedules
        // Route::get('/reschedules', [RescheduleAdminController::class, 'index'])->name('admin.reschedules');
        // Route::post('/reschedules/{id}/approve', ...)->name('admin.reschedule.approve');
        // Route::post('/reschedules/{id}/reject', ...)->name('admin.reschedule.reject');

        // Refunds
        // Route::get('/refunds', [RefundAdminController::class, 'index'])->name('admin.refunds');
        // Route::post('/refunds/{id}/approve', ...)->name('admin.refund.approve');
        // Route::post('/refunds/{id}/reject', ...)->name('admin.refund.reject');
    });
});
