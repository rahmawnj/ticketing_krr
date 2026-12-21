<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'admin_fee_master_id')) {
                $table->unsignedBigInteger('admin_fee_master_id')->nullable()->after('admin_fee');
                $table->index('admin_fee_master_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'admin_fee_master_id')) {
                $table->dropIndex(['admin_fee_master_id']);
                $table->dropColumn('admin_fee_master_id');
            }
        });
    }
};
