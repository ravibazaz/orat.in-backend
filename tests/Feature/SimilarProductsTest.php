<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** "View Similar": products from the same collection(s), not the first 10 products of the shop. */
class SimilarProductsTest extends TestCase
{
    use DatabaseTransactions;

    private function collections(Product $p): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $p->campaign_id))));
    }

    public function test_similar_products_share_a_specific_collection_first()
    {
        $p = Product::where('product_slug', 'aira')->firstOrFail();
        $similar = $this->getJson('/api/web/single-product/aira')->assertOk()->json('similar_products');
        $this->assertNotEmpty($similar);

        // catch-all collections (SHOP ALL, NEW IN) don't count
        $published = Product::where('prod_status', 'Published')->get();
        $sizes = [];
        foreach ($published as $q) foreach ($this->collections($q) as $c) $sizes[$c] = ($sizes[$c] ?? 0) + 1;
        $specific = array_filter($this->collections($p), fn ($c) => $sizes[$c] <= floor($published->count() * 0.35));
        $this->assertNotEmpty($specific, 'test product should be in a specific collection');

        $first = Product::findOrFail($similar[0]['id']);
        $this->assertNotEmpty(array_intersect($specific, $this->collections($first)), 'first result shares a collection');
    }

    public function test_excludes_the_product_and_its_other_colours_and_differs_per_product()
    {
        $zahira = $this->getJson('/api/web/single-product/zahira')->assertOk()->json('similar_products');
        $titles = array_map(fn ($x) => strtoupper(trim($x['product_title'])), $zahira);
        $this->assertNotContains('ZAHIRA', $titles);
        $this->assertSame(count($titles), count(array_unique($titles)), 'one colour per design');

        $aira = $this->getJson('/api/web/single-product/aira')->assertOk()->json('similar_products');
        $this->assertNotSame(array_column($zahira, 'id'), array_column($aira, 'id'), 'list depends on the product');
    }

    public function test_only_published_products_with_prices()
    {
        $similar = $this->getJson('/api/web/single-product/matsya')->assertOk()->json('similar_products');
        foreach ($similar as $s) {
            $this->assertSame('Published', $s['prod_status']);
            $this->assertNotEmpty($s['product_slug']);
        }
    }
}
