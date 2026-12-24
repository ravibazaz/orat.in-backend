<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('exhibition_travel', function (Blueprint $table) {
            if (!Schema::hasColumn('exhibition_travel', 'current_place')) {
                $table->string('current_place')->nullable()->after('date');
            }
            if (!Schema::hasColumn('exhibition_travel', 'destination')) {
                $table->string('destination')->nullable()->after('current_place');
            }
        });
    }

    public function down(): void
    {
        Schema::table('exhibition_travel', function (Blueprint $table) {
            if (Schema::hasColumn('exhibition_travel', 'current_place')) {
                $table->dropColumn('current_place');
            }
            if (Schema::hasColumn('exhibition_travel', 'destination')) {
                $table->dropColumn('destination');
            }
        });
    }
};
