<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Media on S3: where each file lives, and whether its optimized WebP copy is in the bucket too. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            if (!Schema::hasColumn('media', 'storage')) {
                $table->string('storage', 10)->default('local')->index()->after('path'); // local | s3
            }
            if (!Schema::hasColumn('media', 'webp')) {
                $table->boolean('webp')->default(false)->after('storage'); // optimized/<path>.webp in the bucket
            }
            if (!Schema::hasColumn('media', 'offloaded_at')) {
                $table->timestamp('offloaded_at')->nullable()->after('webp');
            }
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            foreach (['offloaded_at', 'webp', 'storage'] as $c) {
                if (Schema::hasColumn('media', $c)) $table->dropColumn($c);
            }
        });
    }
};
