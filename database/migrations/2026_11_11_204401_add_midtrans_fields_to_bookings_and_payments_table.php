<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('snap_token')->nullable()->after('status');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('proof_path')->nullable()->change();
            $table->string('transaction_id')->nullable()->after('booking_id');
            $table->string('payment_type')->nullable()->after('transaction_id');
            $table->string('payment_status')->default('pending')->after('payment_type');
            $table->decimal('gross_amount', 12, 2)->nullable()->after('payment_status');
            $table->json('payload_response')->nullable()->after('gross_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('snap_token');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'transaction_id',
                'payment_type',
                'payment_status',
                'gross_amount',
                'payload_response'
            ]);
        });
    }
};
