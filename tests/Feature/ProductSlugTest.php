<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

/** Product page URLs /products/{slug}: unique slugs (name, name-2, ...) and lookup by slug or id. */
class ProductSlugTest extends TestCase
{
    use DatabaseTransactions;

    private function makeProduct(string $title, ?string $slug = null): Product
    {
        $p = new Product;
        $p->product_title = $title;
        $p->sku = 'SLUG-' . Str::random(8);
        $p->prod_status = 'Published';
        $p->product_slug = $slug ?? Product::uniqueSlug($title);
        $p->save();
        return $p;
    }

    public function test_first_product_gets_the_name_later_ones_get_numbers()
    {
        $name = 'Testname ' . Str::random(6);
        $base = Str::slug($name);
        $a = $this->makeProduct($name);
        $b = $this->makeProduct($name);
        $c = $this->makeProduct($name);
        $this->assertSame([$base, "$base-2", "$base-3"], [$a->product_slug, $b->product_slug, $c->product_slug]);
    }

    public function test_saving_again_keeps_the_same_slug()
    {
        $name = 'Keepme ' . Str::random(6);
        $a = $this->makeProduct($name);
        $b = $this->makeProduct($name);
        $this->assertSame($a->product_slug, Product::uniqueSlug($name, $a->id));
        $this->assertSame($b->product_slug, Product::uniqueSlug($name, $b->id), 'second product keeps its -2 slug');
    }

    public function test_renamed_product_gets_a_slug_for_its_new_name()
    {
        $a = $this->makeProduct('Oldname ' . Str::random(6));
        $new = 'Newname ' . Str::random(6);
        $this->assertSame(Str::slug($new), Product::uniqueSlug($new, $a->id));
    }

    public function test_special_characters_numbers_and_reserved_words()
    {
        $this->assertSame('rose-gold-kurta', Product::baseSlug("Rose & Gold — Kurta!"));
        $this->assertSame('product-2024', Product::baseSlug('2024'), 'never just digits (those are old id URLs)');
        $this->assertSame('product-productdetails', Product::baseSlug('productdetails'));
        $this->assertSame('product', Product::baseSlug('###'));
    }

    public function test_database_rejects_duplicate_slugs()
    {
        $slug = 'dup-' . Str::random(8);
        $this->makeProduct('Dup', $slug);
        $this->expectException(QueryException::class);
        $this->makeProduct('Dup', $slug);
    }

    public function test_all_existing_products_have_unique_slugs()
    {
        $this->assertSame(0, Product::whereNull('product_slug')->orWhere('product_slug', '')->count());
        $this->assertSame(Product::count(), Product::distinct()->count('product_slug'));
    }

    public function test_product_api_finds_product_by_slug_or_id()
    {
        $p = $this->makeProduct('Apitest ' . Str::random(6));
        $bySlug = $this->getJson('/api/web/single-product/' . $p->product_slug)->assertOk()->json('product');
        $byId = $this->getJson('/api/web/single-product/' . $p->id)->assertOk()->json('product');
        $this->assertSame($p->id, $bySlug['id']);
        $this->assertSame($p->product_slug, $bySlug['product_slug']);
        $this->assertSame($bySlug['id'], $byId['id']);
        $this->getJson('/api/web/single-product/no-such-product-' . Str::random(6))->assertNotFound();
    }

    public function test_listing_apis_include_slugs_for_links()
    {
        $this->makeProduct('Listtest ' . Str::random(6));
        $products = $this->getJson('/api/web/products')->assertOk()->json('products');
        $this->assertNotEmpty($products);
        foreach (array_slice($products, 0, 20) as $item) {
            $this->assertNotEmpty($item['product_slug'] ?? null, 'product ' . ($item['id'] ?? '?') . ' has no slug');
        }
    }
}
