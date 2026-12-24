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
        Schema::create('exhibition_products', function (Blueprint $table) {
            $table->id();
            $table->string('product_title');
            $table->string('prod_status')->nullable();
            $table->string('product_short_description')->nullable();
            $table->string('sku')->nullable();
            $table->decimal('discount', 10, 2)->nullable();
            $table->string('discount_type')->nullable();
            $table->longText('description')->nullable();
            $table->boolean('tax_enable')->default(false);

            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('occasion_id')->nullable();
            $table->unsignedBigInteger('designer_id')->nullable();
            $table->unsignedBigInteger('style_id')->nullable();
            $table->unsignedBigInteger('edit_id')->nullable();
            $table->unsignedBigInteger('pattern_id')->nullable();
            $table->unsignedBigInteger('fabric_id')->nullable();

            $table->string('product_thumbail')->nullable();
            $table->string('product_back_image')->nullable();
            $table->string('cover_image')->nullable();

            $table->integer('quantity')->default(0);

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->string('product_slug')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhibition_products');
    }
};
