<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('restrict');
            $table->string('requested_by')->comment('Email tamu yang mengajukan');
            $table->text('reason');
            $table->string('status')->default('submitted')->comment('submitted/approved/rejected');
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete()->comment('Admin yang memutuskan');
            $table->text('decision_reason')->nullable()->comment('Alasan approve/reject dari admin');
            $table->timestamp('requested_at');
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->index(['booking_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cancellations');
    }
};

