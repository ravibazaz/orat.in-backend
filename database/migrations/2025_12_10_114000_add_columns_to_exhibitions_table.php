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
        Schema::table('exhibitions', function (Blueprint $table) {
            if (!Schema::hasColumn('exhibitions', 'name')) {
                $table->string('name')->nullable();
            }
            if (!Schema::hasColumn('exhibitions', 'location')) {
                $table->string('location')->nullable();
            }
            if (!Schema::hasColumn('exhibitions', 'exhibition_date')) {
                $table->date('exhibition_date')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exhibitions', function (Blueprint $table) {
            if (Schema::hasColumn('exhibitions', 'exhibition_date')) {
                $table->dropColumn('exhibition_date');
            }
            if (Schema::hasColumn('exhibitions', 'location')) {
                $table->dropColumn('location');
            }
            if (Schema::hasColumn('exhibitions', 'name')) {
                $table->dropColumn('name');
            }
        });
    }
};
