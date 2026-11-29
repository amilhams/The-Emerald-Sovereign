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
        Schema::table('reschedules', function (Blueprint $table) {
            if (Schema::hasColumn('reschedules', 'price_difference')) {
                $table->dropColumn('price_difference');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reschedules', function (Blueprint $table) {
            $table->decimal('price_difference', 12, 2)->default(0);
        });
    }
};
