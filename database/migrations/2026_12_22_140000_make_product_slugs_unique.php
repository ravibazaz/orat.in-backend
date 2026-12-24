<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Product pages are now /products/{product_slug}, so slugs must be unique.
     * Slugs were just the product name, shared by many products ("swara" x4, "matsya" x6).
     * Oldest product keeps the plain name, later ones get -2, -3 ... ; then a unique index.
     */
    public function up(): void
    {
        $assigned = [];
        DB::table('products')->orderBy('id')->select('id', 'product_title')->get()->each(function ($p) use (&$assigned) {
            $base = Product::baseSlug($p->product_title);
            $slug = $base;
            for ($n = 2; isset($assigned[$slug]); $n++) {
                $slug = $base . '-' . $n;
            }
            $assigned[$slug] = true;
            DB::table('products')->where('id', $p->id)->update(['product_slug' => $slug]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unique('product_slug', 'products_product_slug_unique');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_product_slug_unique');
        });
    }
};
