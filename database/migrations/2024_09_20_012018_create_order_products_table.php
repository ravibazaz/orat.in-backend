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
        Schema::create('order_products', function (Blueprint $table) {
            $table->id();
            $table->integer('gift_id')->nullable();
            $table->integer('gift_order_id')->nullable();
            $table->integer('product_id')->nullable();
            $table->integer('order_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('varient_id')->nullable();
            $table->float('price')->nullable();
            $table->float('saleprice')->nullable();
            $table->string('discount_type')->nullable();
            $table->float('discount')->nullable();
            $table->float('discount_amount')->nullable();
            $table->integer('quantity')->nullable();
            $table->float('amount')->nullable();
            $table->string('gift_name')->nullable();
            $table->string('gift_recipname')->nullable();
            $table->string('gift_recipemail')->nullable();
            $table->text('gift_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_products');
    }
};
