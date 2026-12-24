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
        Schema::table('exhibition_travel', function (Blueprint $table) {
            if (!Schema::hasColumn('exhibition_travel', 'expense_id')) {
                $table->unsignedBigInteger('expense_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('exhibition_travel', 'note')) {
                $table->text('note')->nullable()->after('expenses_cost');
            }
            if (!Schema::hasColumn('exhibition_travel', 'payment_mode')) {
                $table->string('payment_mode')->nullable()->after('note');
            }
        });

        Schema::table('exhibition_hotels', function (Blueprint $table) {
            if (!Schema::hasColumn('exhibition_hotels', 'expense_id')) {
                $table->unsignedBigInteger('expense_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('exhibition_hotels', 'city')) {
                $table->string('city')->nullable()->after('hotel_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exhibition_travel', function (Blueprint $table) {
            if (Schema::hasColumn('exhibition_travel', 'payment_mode')) {
                $table->dropColumn('payment_mode');
            }
            if (Schema::hasColumn('exhibition_travel', 'note')) {
                $table->dropColumn('note');
            }
            if (Schema::hasColumn('exhibition_travel', 'expense_id')) {
                $table->dropColumn('expense_id');
            }
        });

        Schema::table('exhibition_hotels', function (Blueprint $table) {
            if (Schema::hasColumn('exhibition_hotels', 'city')) {
                $table->dropColumn('city');
            }
            if (Schema::hasColumn('exhibition_hotels', 'expense_id')) {
                $table->dropColumn('expense_id');
            }
        });
    }
};
