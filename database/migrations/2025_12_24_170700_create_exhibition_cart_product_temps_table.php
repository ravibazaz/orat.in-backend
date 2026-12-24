<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('exhibition_cart_product_temps')) {
            Schema::create('exhibition_cart_product_temps', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('cart_id')->nullable()->index();
                $table->unsignedBigInteger('product_id')->index();
                $table->unsignedBigInteger('varient_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->integer('quantity')->default(1);
                $table->text('special_note')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('exhibition_cart_product_temps');
    }
};
