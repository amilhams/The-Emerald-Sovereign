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
        Schema::table('refunds', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('refunds', 'transfer_proof')) {
                $columnsToDrop[] = 'transfer_proof';
            }
            if (Schema::hasColumn('refunds', 'admin_notes')) {
                $columnsToDrop[] = 'admin_notes';
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            $table->string('transfer_proof')->nullable();
            $table->text('admin_notes')->nullable();
        });
    }
};
