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
        Schema::table('role_managements', function (Blueprint $table) {
            if (Schema::hasTable('role_managements') && !Schema::hasColumn('role_managements', 'pearl_glory')) {
            Schema::table('role_managements', function (Blueprint $table) {
                $table->tinyInteger('pearl_glory')->default(0)->after('events');
            });
        }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('role_managements') && Schema::hasColumn('role_managements', 'pearl_glory')) {
            Schema::table('role_managements', function (Blueprint $table) {
                $table->dropColumn('pearl_glory');
            });
        }
    }
};
