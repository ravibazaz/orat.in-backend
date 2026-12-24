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
        Schema::table('exhibition_food', function (Blueprint $table) {
            if (!Schema::hasColumn('exhibition_food', 'food_type')) {
                $table->string('food_type')->nullable()->after('food_name');
            }
            if (!Schema::hasColumn('exhibition_food', 'payment_mode')) {
                $table->string('payment_mode')->nullable()->after('expenses_cost');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exhibition_food', function (Blueprint $table) {
            if (Schema::hasColumn('exhibition_food', 'payment_mode')) {
                $table->dropColumn('payment_mode');
            }
            if (Schema::hasColumn('exhibition_food', 'food_type')) {
                $table->dropColumn('food_type');
            }
        });
    }
};
