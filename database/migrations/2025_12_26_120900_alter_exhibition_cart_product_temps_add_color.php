<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('exhibition_cart_product_temps')) {
            Schema::table('exhibition_cart_product_temps', function (Blueprint $table) {
                if (!Schema::hasColumn('exhibition_cart_product_temps', 'product_color_id')) {
                    $table->unsignedBigInteger('product_color_id')->nullable()->after('varient_id');
                }
                if (!Schema::hasColumn('exhibition_cart_product_temps', 'color_code')) {
                    $table->string('color_code', 32)->nullable()->after('product_color_id');
                }
                if (!Schema::hasColumn('exhibition_cart_product_temps', 'color')) {
                    $table->string('color', 64)->nullable()->after('color_code');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('exhibition_cart_product_temps')) {
            Schema::table('exhibition_cart_product_temps', function (Blueprint $table) {
                if (Schema::hasColumn('exhibition_cart_product_temps', 'color')) {
                    $table->dropColumn('color');
                }
                if (Schema::hasColumn('exhibition_cart_product_temps', 'color_code')) {
                    $table->dropColumn('color_code');
                }
                if (Schema::hasColumn('exhibition_cart_product_temps', 'product_color_id')) {
                    $table->dropColumn('product_color_id');
                }
            });
        }
    }
};
