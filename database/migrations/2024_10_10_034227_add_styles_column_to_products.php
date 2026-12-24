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
        Schema::table('products', function (Blueprint $table) {
            $table->integer('style_id')->after('sub_category_id')->nullable();
            $table->integer('edit_id')->after('style_id')->nullable();
            $table->integer('pattern_id')->after('edit_id')->nullable();
            $table->integer('fabric_id')->after('pattern_id')->nullable();
            $table->text('readytoship_enable')->after('todays_deal_enable')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
