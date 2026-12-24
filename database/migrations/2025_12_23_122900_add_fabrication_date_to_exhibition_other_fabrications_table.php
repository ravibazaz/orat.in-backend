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
        Schema::table('exhibition_other_fabrications', function (Blueprint $table) {
            if (!Schema::hasColumn('exhibition_other_fabrications', 'fabrication_date')) {
                $table->date('fabrication_date')->nullable()->after('date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exhibition_other_fabrications', function (Blueprint $table) {
            if (Schema::hasColumn('exhibition_other_fabrications', 'fabrication_date')) {
                $table->dropColumn('fabrication_date');
            }
        });
    }
};
