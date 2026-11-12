<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Handle notifikasi server-to-server dari Midtrans.
     *
     * Endpoint ini DIKECUALIKAN dari CSRF middleware.
     * Validasi keamanan dilakukan melalui signature key SHA512.
     *
     * Alur:
     * 1. Validasi payload tidak kosong
     * 2. Verifikasi signature (via MidtransService)
     * 3. Cari Payment berdasarkan order_id
     * 4. Verifikasi nominal
     * 5. Idempotency check
     * 6. Update Payment + Booking dalam transaksi DB
     */
    public function handle(Request $request)
    {
        $payload = $request->all();

        Log::info('MidtransWebhook: Notifikasi diterima', [
            'order_id'           => $payload['order_id'] ?? 'N/A',
            'transaction_status' => $payload['transaction_status'] ?? 'N/A',
            'payment_type'       => $payload['payment_type'] ?? 'N/A',
        ]);

        // Delegasikan seluruh logika ke MidtransService
        $result = $this->midtransService->processWebhookPayload($payload);

        $httpCode = $result['http_code'] ?? ($result['success'] ? 200 : 400);

        return response()->json(
            ['message' => $result['message']],
            $httpCode
        );
    }
}
