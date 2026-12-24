<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Product listings show newest first. 90 products were imported with the same timestamp,
 * and without an id tie-break the database returned that block oldest first.
 */
class NewestFirstTest extends TestCase
{
    use DatabaseTransactions;

    private function assertNewestFirst(array $ids, string $label): void
    {
        $created = Product::whereIn('id', $ids)->pluck('created_at', 'id');
        $this->assertNotEmpty($ids, $label);
        for ($i = 1; $i < count($ids); $i++) {
            $prev = [$created[$ids[$i - 1]]->timestamp, $ids[$i - 1]];
            $cur = [$created[$ids[$i]]->timestamp, $ids[$i]];
            $this->assertTrue($cur < $prev, "$label: product {$ids[$i]} is newer than {$ids[$i - 1]} but listed after it");
        }
    }

    public function test_listings_are_newest_first_including_equal_timestamps()
    {
        foreach (['', 'campaign_id=2', 'sort_by=newest', 'sort_by=popular', 'size_ids=1-2'] as $q) {
            $ids = array_column($this->getJson('/api/web/products?' . $q)->assertOk()->json('products'), 'id');
            $this->assertNewestFirst($ids, "/products?$q");
        }
        $search = $this->postJson('/api/web/search_products', ['name' => 'a', 'limit' => 50])->assertOk()->json('data');
        $this->assertNewestFirst(array_column($search, 'id'), 'search');
    }

    public function test_equal_prices_are_newest_first_when_sorting_by_price()
    {
        $list = $this->getJson('/api/web/products?sort_by=price_asc')->assertOk()->json('products');
        $created = Product::whereIn('id', array_column($list, 'id'))->pluck('created_at', 'id');
        for ($i = 1; $i < count($list); $i++) {
            $a = $list[$i - 1];
            $b = $list[$i];
            $this->assertLessThanOrEqual((float) $b['price'], (float) $a['price']);
            if ((float) $a['price'] === (float) $b['price']) {
                $this->assertTrue([$created[$b['id']]->timestamp, $b['id']] < [$created[$a['id']]->timestamp, $a['id']], "same price: {$b['id']} newer than {$a['id']}");
            }
        }
    }
}
