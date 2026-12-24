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
        Schema::table('exhibition_other_misc_expenses', function (Blueprint $table) {
            if (!Schema::hasColumn('exhibition_other_misc_expenses', 'misc_expenses_details')) {
                $table->string('misc_expenses_details')->nullable()->after('misc_expenses');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exhibition_other_misc_expenses', function (Blueprint $table) {
            if (Schema::hasColumn('exhibition_other_misc_expenses', 'misc_expenses_details')) {
                $table->dropColumn('misc_expenses_details');
            }
        });
    }
};
