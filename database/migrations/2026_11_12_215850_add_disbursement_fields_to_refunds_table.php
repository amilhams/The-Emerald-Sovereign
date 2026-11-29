<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            $table->string('refund_method')->default('bank_transfer')->after('amount')->comment('bank_transfer / ewallet');
            $table->string('bank_name')->nullable()->after('refund_method');
            $table->string('account_number')->nullable()->after('bank_name');
            $table->string('account_holder_name')->nullable()->after('account_number');
            $table->text('user_notes')->nullable()->after('account_holder_name');
            $table->string('transfer_proof')->nullable()->after('response_payload');
            $table->text('admin_notes')->nullable()->after('transfer_proof');
        });
    }

    public function down(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            $table->dropColumn([
                'refund_method',
                'bank_name',
                'account_number',
                'account_holder_name',
                'user_notes',
                'transfer_proof',
                'admin_notes',
            ]);
        });
    }
};
