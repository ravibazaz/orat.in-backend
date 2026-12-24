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
        if (Schema::hasTable('gift_orders') && !Schema::hasColumn('gift_orders', 'order_id')) {
            Schema::table('gift_orders', function (Blueprint $table) {
                $table->unsignedBigInteger('order_id')->nullable()->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('gift_orders') && Schema::hasColumn('gift_orders', 'order_id')) {
            Schema::table('gift_orders', function (Blueprint $table) {
                $table->dropColumn('order_id');
            });
        }
    }
};
