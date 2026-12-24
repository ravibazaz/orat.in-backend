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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->string('cart_number')->unique();
            $table->integer('user_id')->nullable();
            $table->float('coupon')->nullable();
            $table->float('sub_total')->nullable();
            $table->double('discount')->nullable();
            $table->double('shipping')->nullable();
            $table->float('total_amount');
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
