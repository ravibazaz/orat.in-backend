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
        Schema::create('exhibition_other_packaging_materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exhibition_id')->nullable();
            $table->decimal('pp_amount', 12, 2)->nullable();
            $table->date('pp_date')->nullable();
            $table->decimal('totbags_amount', 12, 2)->nullable();
            $table->date('totbags_date')->nullable();
            $table->decimal('paperbags_amount', 12, 2)->nullable();
            $table->date('paperbages_date')->nullable();
            $table->decimal('tags_amount', 12, 2)->nullable();
            $table->date('tags_date')->nullable();
            $table->decimal('cartoon_amount', 12, 2)->nullable();
            $table->date('cartoon_date')->nullable();
            $table->text('other_details')->nullable();
            $table->decimal('other_amount', 12, 2)->nullable();
            $table->date('other_date')->nullable();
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
        Schema::dropIfExists('exhibition_other_packaging_materials');
    }
};
