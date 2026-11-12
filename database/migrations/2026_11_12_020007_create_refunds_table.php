<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->onDelete('restrict');
            $table->foreignId('cancellation_id')->nullable()->constrained('cancellations')->nullOnDelete();
            $table->decimal('amount', 12, 2)->comment('Nominal refund yang disetujui');
            $table->string('gateway_refund_id')->nullable()->comment('ID refund dari Midtrans');
            $table->string('status')->default('submitted')->comment('submitted/processing/success/failed/rejected');
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete()->comment('Admin yang memproses');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('requested_at');
            $table->timestamp('processed_at')->nullable();
            $table->json('response_payload')->nullable()->comment('Raw response dari Midtrans untuk audit');
            $table->timestamps();

            $table->index(['payment_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};

