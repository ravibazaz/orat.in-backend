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
            if (!Schema::hasColumn('exhibition_other_fabrications', 'price')) {
                $table->decimal('price', 12, 2)->nullable()->after('type');
            }
            if (!Schema::hasColumn('exhibition_other_fabrications', 'quantity')) {
                $table->integer('quantity')->nullable()->after('price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exhibition_other_fabrications', function (Blueprint $table) {
            if (Schema::hasColumn('exhibition_other_fabrications', 'quantity')) {
                $table->dropColumn('quantity');
            }
            if (Schema::hasColumn('exhibition_other_fabrications', 'price')) {
                $table->dropColumn('price');
            }
        });
    }
};
