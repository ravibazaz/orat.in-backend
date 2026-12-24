<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Optional banner schedule (admin → Banner → "Schedule banner" switch): the banner shows on the
 * site only from schedule_starts_at to schedule_ends_at (stored in UTC, entered in India time).
 * Either end may be empty (open-ended).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            if (!Schema::hasColumn('banners', 'schedule_enabled')) {
                $table->boolean('schedule_enabled')->default(false)->after('timer_ends_at');
            }
            if (!Schema::hasColumn('banners', 'schedule_starts_at')) {
                $table->timestamp('schedule_starts_at')->nullable()->after('schedule_enabled');
            }
            if (!Schema::hasColumn('banners', 'schedule_ends_at')) {
                $table->timestamp('schedule_ends_at')->nullable()->after('schedule_starts_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            foreach (['schedule_ends_at', 'schedule_starts_at', 'schedule_enabled'] as $col) {
                if (Schema::hasColumn('banners', $col)) $table->dropColumn($col);
            }
        });
    }
};
