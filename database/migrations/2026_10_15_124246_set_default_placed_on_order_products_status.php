<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('order_products')
            ->whereNull('status')
            ->orWhere('status', '')
            ->update(['status' => 'Placed']);

        Schema::table('order_products', function (Blueprint $table) {
            $table->string('status')->default('Placed')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_products', function (Blueprint $table) {
            $table->string('status')->nullable()->default(null)->change();
        });
    }
};
