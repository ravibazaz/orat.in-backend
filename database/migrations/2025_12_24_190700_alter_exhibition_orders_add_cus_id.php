<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('exhibition_orders')) {
            Schema::table('exhibition_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('exhibition_orders', 'cus_id')) {
                    $table->unsignedBigInteger('cus_id')->nullable()->after('user_address_id');
                }
                // Make address nullable to support direct email/phone orders
                if (Schema::hasColumn('exhibition_orders', 'user_address_id')) {
                    try { $table->unsignedBigInteger('user_address_id')->nullable()->change(); } catch (\Throwable $e) {}
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('exhibition_orders')) {
            Schema::table('exhibition_orders', function (Blueprint $table) {
                if (Schema::hasColumn('exhibition_orders', 'cus_id')) {
                    $table->dropColumn('cus_id');
                }
            });
        }
    }
};
