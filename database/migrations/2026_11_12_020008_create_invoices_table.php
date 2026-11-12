<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('restrict');
            $table->string('invoice_number')->unique()->comment('Nomor dokumen unik, format: INV-YYYYMMDD-XXXXX');
            $table->string('document_type')->comment('invoice / receipt');
            $table->decimal('total_cost', 12, 2);
            $table->timestamp('issued_at');
            $table->string('file_path')->nullable()->comment('Path file PDF di storage');
            $table->timestamps();

            $table->index(['booking_id', 'document_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

