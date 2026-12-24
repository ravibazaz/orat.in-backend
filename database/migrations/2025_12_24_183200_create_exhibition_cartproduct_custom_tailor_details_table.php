<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('exhibition_cartproduct_custom_tailor_details')) {
            Schema::create('exhibition_cartproduct_custom_tailor_details', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('cart_item_id')->index();
                $table->unsignedBigInteger('cart_id')->index();
                $table->unsignedBigInteger('product_id')->index();
                $table->unsignedBigInteger('varient_id')->nullable()->index();
                $table->string('unit_type', 16)->nullable();
                $table->string('shoulder')->nullable();
                $table->string('top_length')->nullable();
                $table->string('bust')->nullable();
                $table->string('bottom_length')->nullable();
                $table->string('armhole')->nullable();
                $table->string('front_length_depth')->nullable();
                $table->string('sleeve_length')->nullable();
                $table->string('crotch_length')->nullable();
                $table->string('bicep')->nullable();
                $table->string('back_neck_depth')->nullable();
                $table->string('eibow')->nullable();
                $table->string('thigh_circumferences')->nullable();
                $table->string('waist')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('exhibition_cartproduct_custom_tailor_details');
    }
};
