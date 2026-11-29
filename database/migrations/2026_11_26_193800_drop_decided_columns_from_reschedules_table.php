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
            // Drop foreign key first jika ada
            if (Schema::hasColumn('reschedules', 'decided_by')) {
                $table->dropForeign(['decided_by']);
                $table->dropColumn('decided_by');
            }
            if (Schema::hasColumn('reschedules', 'decided_at')) {
                $table->dropColumn('decided_at');
            }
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
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->decimal('price_difference', 12, 2)->default(0);
        });
    }
};
