<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Restrukturisasi tabel payments:
 *
 * Perubahan utama:
 * 1. Tambah order_id (unik per percobaan pembayaran Midtrans)
 * 2. Tambah snap_token (pindah dari bookings)
 * 3. Rename payment_status → gateway_status (status mentah dari Midtrans)
 * 4. Tambah internal_status (status internal sistem: pending/paid/failed/expired/refunded)
 * 5. Tambah paid_at timestamp
 * 6. Tambah expires_at
 * 7. Ubah FK dari cascade → restrict (agar histori tidak terhapus)
 * 8. Hapus proof_path (alur upload manual sudah digantikan Midtrans)
 *
 * Order ID format: {booking_code}-PAY-{timestamp}
 * Ini memungkinkan satu booking punya banyak percobaan pembayaran.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Tambah kolom baru (sementara nullable)
        Schema::table('payments', function (Blueprint $table) {
            $table->string('order_id')->nullable()->after('booking_id')->comment('Unique ID per payment attempt, sent to Midtrans');
            $table->string('snap_token')->nullable()->after('order_id')->comment('Midtrans Snap token, pindah dari bookings');
            $table->string('gateway_status')->nullable()->after('gross_amount')->comment('Raw status dari Midtrans: pending/settlement/capture/deny/expire/cancel');
            $table->string('internal_status')->default('pending')->after('gateway_status')->comment('Status internal: pending/paid/failed/expired/refunded');
            $table->timestamp('paid_at')->nullable()->after('internal_status');
            $table->timestamp('expires_at')->nullable()->after('paid_at');
        });

        // Step 2: Migrasi data — isi order_id dari booking_code
        // dan pindahkan gateway data dari kolom lama
        $payments = DB::table('payments')->get();
        foreach ($payments as $payment) {
            $booking = DB::table('bookings')->where('id', $payment->booking_id)->first();
            $bookingCode = $booking ? $booking->booking_code : 'UNK-' . $payment->booking_id;

            // Tentukan internal_status dari payment_status lama
            $gatewayStatus = $payment->payment_status ?? 'pending';
            $internalStatus = match($gatewayStatus) {
                'settlement', 'capture' => 'paid',
                'pending'               => 'pending',
                'deny', 'cancel', 'failure' => 'failed',
                'expire'                => 'expired',
                default                 => 'pending',
            };

            $paidAt = in_array($gatewayStatus, ['settlement', 'capture'])
                ? $payment->updated_at
                : null;

            DB::table('payments')
                ->where('id', $payment->id)
                ->update([
                    'order_id'        => $bookingCode . '-PAY-' . $payment->id,
                    'gateway_status'  => $gatewayStatus,
                    'internal_status' => $internalStatus,
                    'paid_at'         => $paidAt,
                ]);
        }

        // Step 3: Buat order_id NOT NULL dan UNIQUE
        Schema::table('payments', function (Blueprint $table) {
            $table->string('order_id')->nullable(false)->unique()->change();
        });

        // Step 4: Hapus kolom lama yang sudah digantikan
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('payment_status'); // sudah digantikan gateway_status + internal_status
            $table->dropColumn('proof_path');     // alur upload manual dihapus
        });

        // Step 5: Perbaiki FK booking_id dari cascade ke restrict
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['booking_id']);
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('proof_path')->nullable();
            $table->string('payment_status')->default('pending');
        });

        DB::table('payments')->update(['payment_status' => DB::raw('gateway_status')]);

        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['order_id']);
            $table->dropColumn(['order_id', 'snap_token', 'gateway_status', 'internal_status', 'paid_at', 'expires_at']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['booking_id']);
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
        });
    }
};

