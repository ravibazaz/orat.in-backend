<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('exhibition_order_product_custom_tailor_details')) {
            Schema::create('exhibition_order_product_custom_tailor_details', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('product_id')->nullable()->index();
                $table->unsignedBigInteger('varient_id')->nullable()->index();
                $table->string('email')->nullable();
                $table->string('phone', 32)->nullable();
                $table->string('unit_type', 16)->nullable();
                // 20 measurements
                $table->string('shoulder')->nullable();
                $table->string('top_length')->nullable();
                $table->string('bust')->nullable();
                $table->string('bottom_length')->nullable();
                $table->string('under_bust')->nullable();
                $table->string('kurta_length')->nullable();
                $table->string('armhole')->nullable();
                $table->string('front_length_depth')->nullable();
                $table->string('sleeve_length')->nullable();
                $table->string('crotch_length')->nullable();
                $table->string('bicep')->nullable();
                $table->string('back_neck_depth')->nullable();
                $table->string('eibow')->nullable();
                $table->string('elbow')->nullable();
                $table->string('thigh_circumferences')->nullable();
                $table->string('waist')->nullable();
                $table->string('knee_circumferences')->nullable();
                $table->string('calf_circumferences')->nullable();
                $table->string('lower_waist')->nullable();
                $table->string('ankle_circumferences')->nullable();
                $table->string('hip')->nullable();
                $table->text('special_note')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('exhibition_order_product_custom_tailor_details');
    }
};
