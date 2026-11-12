<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reschedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('restrict');
            $table->date('old_check_in');
            $table->date('old_check_out');
            $table->date('new_check_in');
            $table->date('new_check_out');
            $table->decimal('price_difference', 12, 2)->default(0)->comment('Positif = tamu bayar tambahan, negatif = selisih lebih murah');
            $table->string('status')->default('submitted')->comment('submitted/approved/rejected/completed');
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('decision_reason')->nullable();
            $table->timestamp('requested_at');
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->index(['booking_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reschedules');
    }
};

