<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Mail\PaymentSuccessMail;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey   = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = (bool) config('midtrans.is_sanitized');
        Config::$is3ds       = (bool) config('midtrans.is_3ds');
    }

    /*
    |--------------------------------------------------------------------------
    | Snap Token
    |--------------------------------------------------------------------------
    */

    /**
     * Dapatkan atau buat Snap Token untuk payment record.
     *
     * Berbeda dari versi lama: token sekarang disimpan di Payment, bukan Booking.
     * Setiap payment attempt punya order_id dan snap_token sendiri.
     *
     * @throws Exception jika Midtrans gagal
     */
    public function getOrCreateSnapToken(Payment $payment): string
    {
        // Gunakan token yang sudah ada jika masih valid
        if (!empty($payment->snap_token)) {
            return $payment->snap_token;
        }

        $booking = $payment->booking;
        $names   = explode(' ', trim($booking->guest_name), 2);

        $params = [
            'transaction_details' => [
                'order_id'    => $payment->order_id, // unik per payment attempt
                'gross_amount'=> (int) round($payment->gross_amount),
            ],
            'customer_details' => [
                'first_name' => $names[0] ?? 'Guest',
                'last_name'  => $names[1] ?? '',
                'email'      => $booking->guest_email,
                'phone'      => $booking->guest_phone ?? '',
            ],
            'item_details' => [
                [
                    'id'       => 'ROOM-' . $booking->room_id,
                    'price'    => (int) round($payment->gross_amount),
                    'quantity' => 1,
                    'name'     => ($booking->room->roomType->name ?? 'Kamar') .
                                  ' (' . $booking->check_in->format('d M') .
                                  ' - ' . $booking->check_out->format('d M Y') . ')',
                ],
            ],
            // Expiry sesuai expires_at booking
            'expiry' => $booking->expires_at ? [
                'start_time'  => $booking->expires_at->subHours(24)->format('Y-m-d H:i:s O'),
                'unit'        => 'hours',
                'duration'    => 24,
            ] : [],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            $payment->snap_token = $snapToken;
            $payment->save();

            return $snapToken;
        } catch (Exception $e) {
            Log::error('MidtransService: Gagal membuat Snap Token', [
                'order_id'    => $payment->order_id,
                'booking_code'=> $booking->booking_code,
                'error'       => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Buat Payment record baru dan generate Snap Token untuk booking.
     * Dipanggil dari ReservationService saat booking dibuat.
     *
     * @throws Exception
     */
    public function createPaymentForBooking(Booking $booking): Payment
    {
        // Buat order_id unik per percobaan: {booking_code}-PAY-{timestamp}
        $orderId = $booking->booking_code . '-PAY-' . now()->format('YmdHis');

        // Buat Payment record
        $payment = Payment::create([
            'booking_id'      => $booking->id,
            'order_id'        => $orderId,
            'payment_type'    => null,       // diisi dari webhook
            'gateway_status'  => null,       // diisi dari webhook
            'internal_status' => Payment::INT_PENDING,
            'gross_amount'    => $booking->total_price,
            'expires_at'      => $booking->expires_at,
        ]);

        // Langsung generate snap token
        $this->getOrCreateSnapToken($payment);

        return $payment;
    }

    /*
    |--------------------------------------------------------------------------
    | Verifikasi Webhook
    |--------------------------------------------------------------------------
    */

    /**
     * Verifikasi signature key dari Midtrans webhook.
     * Wajib dipanggil sebelum memproses payload apapun.
     *
     * Rumus: SHA512(order_id + status_code + gross_amount + server_key)
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = config('midtrans.server_key');
        $expected  = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Proses payload webhook dari Midtrans secara idempoten.
     *
     * - Idempoten: callback yang sama tidak akan mengubah status yang sudah final.
     * - Verifikasi: signature, order_id, nominal.
     * - Atomic: update payment dan booking dalam satu transaksi DB.
     *
     * @param  array $payload  payload dari Midtrans webhook
     * @return array ['success' => bool, 'message' => string, 'booking_status' => string|null]
     */
    public function processWebhookPayload(array $payload): array
    {
        $orderId         = $payload['order_id']         ?? null;
        $statusCode      = $payload['status_code']      ?? null;
        $grossAmount     = $payload['gross_amount']      ?? null;
        $signatureKey    = $payload['signature_key']    ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus     = $payload['fraud_status']     ?? null;
        $paymentType     = $payload['payment_type']     ?? null;
        $transactionId   = $payload['transaction_id']   ?? null;

        // --- Validasi field wajib ---
        if (!$orderId || !$statusCode || !$grossAmount || !$signatureKey) {
            Log::warning('MidtransWebhook: Payload tidak lengkap', ['payload' => $payload]);
            return ['success' => false, 'message' => 'Payload tidak lengkap', 'http_code' => 400];
        }

        // --- Verifikasi Signature ---
        $signatureValid = $this->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey);

        if (!$signatureValid) {
            Log::warning('MidtransWebhook: Signature tidak valid', [
                'order_id' => $orderId,
                'received' => $signatureKey,
            ]);

            // Di production: TOLAK request dengan signature tidak valid
            if (config('midtrans.is_production')) {
                return ['success' => false, 'message' => 'Signature tidak valid', 'http_code' => 403];
            }

            // Di sandbox/dev: lanjutkan tapi catat peringatan
            // Set DEV_SKIP_SIGNATURE_CHECK=true di .env hanya untuk testing lokal
            if (!config('midtrans.dev_skip_signature_check', false)) {
                return ['success' => false, 'message' => 'Signature tidak valid (dev mode)', 'http_code' => 403];
            }

            Log::warning('MidtransWebhook: Signature dilewati (DEV_SKIP_SIGNATURE_CHECK=true)', [
                'order_id' => $orderId,
            ]);
        }

        // --- Cari Payment record berdasarkan order_id ---
        $payment = Payment::where('order_id', $orderId)->first();

        if (!$payment) {
            Log::warning('MidtransWebhook: Payment tidak ditemukan', ['order_id' => $orderId]);
            return ['success' => false, 'message' => 'Payment tidak ditemukan', 'http_code' => 404];
        }

        $booking = $payment->booking;

        if (!$booking) {
            Log::error('MidtransWebhook: Booking tidak ditemukan untuk payment', [
                'order_id'   => $orderId,
                'payment_id' => $payment->id,
            ]);
            return ['success' => false, 'message' => 'Booking tidak ditemukan', 'http_code' => 404];
        }

        // --- Verifikasi Nominal ---
        // Bandingkan gross_amount dari Midtrans dengan yang tersimpan di database
        $dbAmount      = (float) $payment->gross_amount;
        $webhookAmount = (float) str_replace(',', '', $grossAmount); // Midtrans kadang kirim dengan format "150000.00"

        if (abs($dbAmount - $webhookAmount) > 1) { // toleransi Rp 1 untuk pembulatan
            Log::error('MidtransWebhook: Nominal tidak cocok', [
                'order_id'      => $orderId,
                'db_amount'     => $dbAmount,
                'webhook_amount'=> $webhookAmount,
            ]);
            return ['success' => false, 'message' => 'Nominal tidak cocok', 'http_code' => 400];
        }

        // --- Idempotency Check ---
        // Jika payment sudah dalam status final, jangan proses ulang
        $finalStatuses = [Payment::INT_PAID, Payment::INT_REFUNDED];
        if (in_array($payment->internal_status, $finalStatuses)) {
            Log::info('MidtransWebhook: Payment sudah dalam status final, diabaikan (idempoten)', [
                'order_id'       => $orderId,
                'current_status' => $payment->internal_status,
                'incoming'       => $transactionStatus,
            ]);
            return ['success' => true, 'message' => 'Sudah diproses (idempoten)', 'http_code' => 200];
        }

        // --- Update Payment dan Booking dalam transaksi DB ---
        $newInternalStatus = Payment::mapGatewayToInternal($transactionStatus, $fraudStatus);

        \Illuminate\Support\Facades\DB::transaction(function () use (
            $payment, $booking, $transactionStatus, $fraudStatus,
            $paymentType, $transactionId, $grossAmount, $payload, $newInternalStatus
        ) {
            // Update payment record
            $payment->transaction_id  = $transactionId;
            $payment->payment_type    = $paymentType;
            $payment->gateway_status  = $transactionStatus;
            $payment->internal_status = $newInternalStatus;
            $payment->payload_response= $payload;

            if ($newInternalStatus === Payment::INT_PAID) {
                $payment->paid_at    = now();
                $payment->snap_token = null; // bersihkan token setelah lunas
            }

            $payment->save();

            // Update booking status berdasarkan hasil payment
            if ($newInternalStatus === Payment::INT_PAID) {
                // Hanya update booking jika belum confirmed/checked_in
                if ($booking->status === Booking::STATUS_PENDING) {
                    $booking->status     = Booking::STATUS_CONFIRMED;
                    $booking->expires_at = null;
                    $booking->save();

                    Log::info('MidtransWebhook: Booking dikonfirmasi', [
                        'booking_code' => $booking->booking_code,
                        'order_id'     => $payment->order_id,
                    ]);
                }
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'])) {
                // Pembayaran gagal/expired — booking kembali ke pending agar bisa bayar ulang
                // JANGAN ubah ke cancelled karena customer mungkin ingin coba lagi
                if ($booking->status === Booking::STATUS_PENDING) {
                    // Bersihkan snap_token agar bisa generate yang baru
                    // (payment record tetap tersimpan sebagai histori)
                    // Booking status tetap pending_payment
                    $booking->save();
                }

                Log::info('MidtransWebhook: Transaksi tidak berhasil', [
                    'booking_code'=> $booking->booking_code,
                    'order_id'    => $payment->order_id,
                    'status'      => $transactionStatus,
                ]);
            }
        });

        // Kirim email konfirmasi pembayaran lunas jika status pembayaran telah 'paid'
        if ($newInternalStatus === Payment::INT_PAID) {
            try {
                $emailService = app(EmailNotificationService::class);
                $freshBooking = $booking->fresh(['room.roomType', 'guest']);
                $freshPayment = $payment->fresh();
                $emailService->send(
                    $freshBooking,
                    'payment_confirmed',
                    new PaymentSuccessMail($freshBooking, $freshPayment)
                );
            } catch (\Throwable $e) {
                Log::error('MidtransService: Gagal memicu pengiriman email pembayaran', [
                    'order_id' => $orderId,
                    'error'    => $e->getMessage(),
                ]);
            }
        }

        return [
            'success'        => true,
            'message'        => 'Webhook diproses',
            'http_code'      => 200,
            'booking_status' => $booking->fresh()->status,
            'payment_status' => $newInternalStatus,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Refund
    |--------------------------------------------------------------------------
    */

    /**
     * Kirim permintaan refund ke Midtrans.
     *
     * @param  Payment $payment  payment yang akan di-refund
     * @param  float   $amount   nominal refund (tidak boleh melebihi payment->gross_amount)
     * @param  string  $reason   alasan refund
     * @return array   ['success' => bool, 'refund_id' => string|null, 'message' => string]
     */
    public function requestRefund(Payment $payment, float $amount, string $reason): array
    {
        if (!$payment->isVerifiedSuccessful()) {
            return [
                'success' => false,
                'message' => 'Hanya payment yang terverifikasi berhasil yang bisa di-refund.',
                'refund_id' => null,
            ];
        }

        if ($amount > (float) $payment->gross_amount) {
            return [
                'success'   => false,
                'message'   => 'Nominal refund melebihi jumlah yang dibayar.',
                'refund_id' => null,
            ];
        }

        $refundKey = 'refund-' . $payment->order_id . '-' . now()->format('YmdHis');

        try {
            // Panggil Midtrans Refund API
            $response = Transaction::refund($payment->order_id, [
                'refund_key' => $refundKey,
                'amount'     => (int) round($amount),
                'reason'     => $reason,
            ]);

            Log::info('MidtransService: Refund berhasil diinisiasi', [
                'order_id'  => $payment->order_id,
                'amount'    => $amount,
                'refund_key'=> $refundKey,
            ]);

            return [
                'success'   => true,
                'message'   => 'Refund berhasil diinisiasi',
                'refund_id' => $response->refund_key ?? $refundKey,
                'response'  => (array) $response,
            ];
        } catch (Exception $e) {
            Log::error('MidtransService: Gagal request refund', [
                'order_id' => $payment->order_id,
                'amount'   => $amount,
                'error'    => $e->getMessage(),
            ]);

            return [
                'success'   => false,
                'message'   => 'Gagal mengirim refund ke Midtrans: ' . $e->getMessage(),
                'refund_id' => null,
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Rekonsiliasi
    |--------------------------------------------------------------------------
    */

    /**
     * Cek status transaksi langsung ke Midtrans (untuk rekonsiliasi).
     * Dipakai jika webhook tidak diterima atau terlambat.
     *
     * @param  string $orderId
     * @return array
     */
    public function checkTransactionStatus(string $orderId): array
    {
        try {
            $status = Transaction::status($orderId);

            Log::info('MidtransService: Status transaksi dicek', [
                'order_id'           => $orderId,
                'transaction_status' => $status->transaction_status ?? 'unknown',
            ]);

            return [
                'success'  => true,
                'data'     => (array) $status,
                'status'   => $status->transaction_status ?? null,
            ];
        } catch (Exception $e) {
            Log::error('MidtransService: Gagal cek status transaksi', [
                'order_id' => $orderId,
                'error'    => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data'    => [],
            ];
        }
    }
}
