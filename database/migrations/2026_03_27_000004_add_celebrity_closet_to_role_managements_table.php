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
        if (Schema::hasTable('role_managements') && !Schema::hasColumn('role_managements', 'celebrity_closet')) {
            Schema::table('role_managements', function (Blueprint $table) {
                $table->tinyInteger('celebrity_closet')->default(0)->after('events');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('role_managements') && Schema::hasColumn('role_managements', 'celebrity_closet')) {
            Schema::table('role_managements', function (Blueprint $table) {
                $table->dropColumn('celebrity_closet');
            });
        }
    }
};
