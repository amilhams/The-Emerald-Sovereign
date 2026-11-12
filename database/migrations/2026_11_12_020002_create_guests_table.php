<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->timestamps();

            $table->index('email');
        });

        // Migrasi data tamu dari bookings yang ada ke guests
        // lalu update guest_id di bookings (dilakukan di migration bookings)
        $bookings = DB::table('bookings')->whereNull('deleted_at')->get();
        $guestMap = []; // email => guest_id

        foreach ($bookings as $booking) {
            $email = $booking->guest_email;
            if (!isset($guestMap[$email])) {
                $guestId = DB::table('guests')->insertGetId([
                    'full_name'  => $booking->guest_name,
                    'email'      => $email,
                    'telephone'  => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $guestMap[$email] = $guestId;
            }
        }

        // Simpan mapping ke cache sementara untuk dipakai migration bookings
        // (ini hanya di-seed ulang oleh migration bookings)
    }

    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};

