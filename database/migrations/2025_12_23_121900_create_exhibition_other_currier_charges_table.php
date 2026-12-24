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
        Schema::create('exhibition_other_currier_charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('courier_id')->nullable()->index();
            $table->string('from_city')->nullable();
            $table->string('to_city')->nullable();
            $table->string('travel_mode')->nullable();
            $table->string('piece')->nullable();
            $table->string('weight')->nullable();
            $table->string('tracking_no')->nullable();
            $table->string('courier_charges')->nullable();
            $table->string('courier_company')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhibition_other_currier_charges');
    }
};
