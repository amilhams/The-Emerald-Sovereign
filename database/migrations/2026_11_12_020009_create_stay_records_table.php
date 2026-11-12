<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stay_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('restrict')->unique()->comment('Satu booking = satu stay record');
            $table->foreignId('check_in_admin_id')->nullable()->constrained('users')->nullOnDelete()->comment('Admin yang mencatat check-in');
            $table->foreignId('check_out_admin_id')->nullable()->constrained('users')->nullOnDelete()->comment('Admin yang mencatat check-out');
            $table->timestamp('check_in_time')->nullable()->comment('Waktu aktual check-in');
            $table->timestamp('check_out_time')->nullable()->comment('Waktu aktual check-out');
            $table->string('stay_status')->default('expected')->comment('expected/checked_in/checked_out');
            $table->text('notes')->nullable()->comment('Catatan operasional dari admin');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stay_records');
    }
};

