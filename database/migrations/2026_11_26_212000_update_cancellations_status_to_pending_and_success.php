<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update existing records in cancellations table
        DB::table('cancellations')
            ->where('status', 'submitted')
            ->update(['status' => 'pending']);

        DB::table('cancellations')
            ->where('status', 'approved')
            ->update(['status' => 'success']);

        // 2. Change column default to 'pending'
        Schema::table('cancellations', function (Blueprint $table) {
            $table->string('status')->default('pending')->comment('pending/success')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('cancellations')
            ->where('status', 'pending')
            ->update(['status' => 'submitted']);

        DB::table('cancellations')
            ->where('status', 'success')
            ->update(['status' => 'approved']);

        Schema::table('cancellations', function (Blueprint $table) {
            $table->string('status')->default('submitted')->comment('submitted/approved/rejected')->change();
        });
    }
};
