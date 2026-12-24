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
        Schema::create('exhibition_commissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('expense_id')->nullable()->index();
            $table->string('model_name')->nullable();
            $table->date('date')->nullable();
            $table->string('travel_mode')->nullable();
            $table->string('flight_number')->nullable();
            $table->float('expenses_cost')->nullable();
            $table->string('exhibition_type')->nullable();
            $table->date('payment_date')->nullable();
            $table->string('payment_mode')->nullable();
            $table->decimal('payment_amount', 15, 2)->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhibition_commissions');
    }
};
