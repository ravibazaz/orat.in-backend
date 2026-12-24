<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Product page "Care" text, editable per product in admin (was hard-coded in the shop).
 * Existing products get the text the shop showed until now, so nothing changes until edited.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'care')) {
            Schema::table('products', function (Blueprint $table) {
                $table->text('care')->nullable()->after('fit');
            });
        }
        DB::table('products')->whereNull('care')->update(['care' => Product::DEFAULT_CARE]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'care')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('care');
            });
        }
    }
};
