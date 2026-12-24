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
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'note')) {
                $table->text('note')->nullable()->after('discount_type');
            }
            if (!Schema::hasColumn('products', 'component')) {
                $table->text('component')->nullable()->after('note');
            }
            if (!Schema::hasColumn('products', 'fit')) {
                $table->text('fit')->nullable()->after('component');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('products', 'note')) {
                $columns[] = 'note';
            }
            if (Schema::hasColumn('products', 'component')) {
                $columns[] = 'component';
            }
            if (Schema::hasColumn('products', 'fit')) {
                $columns[] = 'fit';
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
