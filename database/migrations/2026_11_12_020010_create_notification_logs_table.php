<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel log pengiriman email.
 * Nama tabel: notification_logs (menghindari konflik dengan tabel bawaan Laravel)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('restrict');
            $table->string('recipient_email');
            $table->string('subject');
            $table->string('type')->comment('booking_created/payment_confirmed/cancellation_update/reschedule_update/refund_update/checkin_reminder');
            $table->string('delivery_status')->default('pending')->comment('pending/sent/failed');
            $table->timestamp('sent_at')->nullable();
            $table->text('error_message')->nullable()->comment('Pesan error jika pengiriman gagal (sanitasi, tanpa data sensitif)');
            $table->integer('retry_count')->default(0);
            $table->timestamps();

            $table->index(['booking_id', 'type']);
            $table->index('delivery_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};

