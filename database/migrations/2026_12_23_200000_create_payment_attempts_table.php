<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Every Razorpay checkout attempt, so the dashboard can show paid / failed / abandoned payments
 * (an order row only exists after a successful payment). Counts start from deployment.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payment_attempts')) return;
        Schema::create('payment_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('razorpay_order_id', 64)->unique();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('status', 20)->default('created')->index(); // created | paid | failed | abandoned
            $table->string('payment_id', 64)->nullable()->index();
            $table->string('failure_reason', 500)->nullable();
            $table->timestamps();
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_attempts');
    }
};
