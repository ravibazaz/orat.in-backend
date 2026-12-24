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
        Schema::create('exhibition_hotel_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exhibition_hotel_id');
            $table->string('payment_mode')->nullable();
            $table->decimal('payment_amount', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhibition_hotel_payments');
    }
};
