<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Restrukturisasi tabel bookings:
 *
 * Perubahan utama:
 * 1. Tambah guest_id FK ke guests
 * 2. Tambah guest_phone
 * 3. Ganti status enum lama ke string dengan nilai baru
 * 4. Pindahkan snap_token ke payments (hapus dari bookings)
 * 5. Ubah FK room_id dari cascade ke restrict
 * 6. Hapus softDeletes — gunakan status eksplisit (cancelled/expired)
 *
 * Status mapping:
 *   PENDING    → pending_payment
 *   INVOICED   → pending_payment  (status lama alur upload manual)
 *   PAID       → confirmed
 *   CONFIRMED  → confirmed
 *   COMPLETED  → checked_out
 *   REJECTED   → cancelled
 */
return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Tambah kolom baru
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('guest_id')->nullable()->after('room_id')->constrained('guests')->nullOnDelete();
            $table->string('guest_phone')->nullable()->after('guest_email');
            $table->string('booking_status')->default('pending_payment')->after('total_price');
        });

        // Step 2: Migrasi status lama ke booking_status baru
        $statusMap = [
            'PENDING'   => 'pending_payment',
            'INVOICED'  => 'pending_payment',
            'PAID'      => 'confirmed',
            'CONFIRMED' => 'confirmed',
            'COMPLETED' => 'checked_out',
            'REJECTED'  => 'cancelled',
        ];

        foreach ($statusMap as $old => $new) {
            DB::table('bookings')
                ->where('status', $old)
                ->update(['booking_status' => $new]);
        }

        // Status untuk soft-deleted records (REJECTED biasanya didelete)
        DB::table('bookings')
            ->whereNotNull('deleted_at')
            ->update(['booking_status' => 'cancelled']);

        // Step 3: Isi guest_id dari data tamu yang sudah ada di guests
        $bookings = DB::table('bookings')->get();
        foreach ($bookings as $booking) {
            $guest = DB::table('guests')->where('email', $booking->guest_email)->first();
            if ($guest) {
                DB::table('bookings')
                    ->where('id', $booking->id)
                    ->update(['guest_id' => $guest->id]);
            }
        }

        // Step 4: Tambah index untuk performa query
        Schema::table('bookings', function (Blueprint $table) {
            $table->index('booking_status');
            $table->index(['check_in', 'check_out']);
        });

        // Step 5: Hapus kolom lama yang sudah digantikan
        Schema::table('bookings', function (Blueprint $table) {
            // Hapus status enum lama (ganti dengan booking_status)
            $table->dropColumn('status');
            // Hapus snap_token (pindah ke payments)
            $table->dropColumn('snap_token');
            // Hapus softDeletes (deleted_at) — gunakan status eksplisit
            $table->dropSoftDeletes();
        });

        // Step 6: Rename booking_status → status
        Schema::table('bookings', function (Blueprint $table) {
            $table->renameColumn('booking_status', 'status');
        });

        // Step 7: Perbaiki FK room_id dari cascade ke restrict
        // (agar hapus room tidak otomatis hapus booking historis)
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['room_id']);
            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->softDeletes();
            $table->string('snap_token')->nullable()->after('status');
        });

        // Tambah balik enum lama
        DB::statement("ALTER TABLE bookings ADD COLUMN status_old ENUM('PENDING','INVOICED','PAID','CONFIRMED','COMPLETED','REJECTED') DEFAULT 'PENDING' AFTER snap_token");

        // Migrasi balik
        $reverseMap = [
            'pending_payment' => 'PENDING',
            'confirmed'       => 'CONFIRMED',
            'checked_in'      => 'CONFIRMED',
            'checked_out'     => 'COMPLETED',
            'cancelled'       => 'REJECTED',
            'expired'         => 'REJECTED',
        ];
        foreach ($reverseMap as $new => $old) {
            DB::table('bookings')->where('status', $new)->update(['status_old' => $old]);
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['status', 'guest_id', 'guest_phone', 'booking_status']);
        });

        DB::statement("ALTER TABLE bookings RENAME COLUMN status_old TO status");
    }
};

