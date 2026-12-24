<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Product cards show the smallest size's price ("starting at"). The listing APIs must send that
 * price straight away – they used to send the last-added variant's price, and the card then
 * jumped to the smallest size's price a moment after the page opened.
 */
class CardPriceTest extends TestCase
{
    use DatabaseTransactions;

    private const ORDER = ['3xs', 'xxs', 'xs', 's', 'm', 'l', 'xl', '2xl', 'xxl', '3xl', 'xxxl', '4xl', '5xl', '6xl'];

    /** What the shop's card code shows after loading the sizes (smallest size first, unknown last). */
    private function smallestSizePrices(array $ids): array
    {
        $data = $this->postJson('/api/web/product_card_prices', ['ids' => $ids])->assertOk()->json('data');
        $out = [];
        foreach ($data as $id => $info) {
            $v = $info['productvariants'] ?? [];
            if (!$v) continue;
            usort($v, function ($a, $b) {
                $x = array_search(strtolower(trim($a['size'])), self::ORDER, true);
                $y = array_search(strtolower(trim($b['size'])), self::ORDER, true);
                if ($x === false && $y === false) return 0;
                if ($x === false) return 1;
                if ($y === false) return -1;
                return $x - $y;
            });
            $out[$id] = (float) $v[0]['price'];
        }
        return $out;
    }

    public function test_listing_price_is_the_final_card_price()
    {
        $products = array_slice($this->getJson('/api/web/products')->assertOk()->json('products'), 0, 100);
        $this->assertNotEmpty($products);
        $final = $this->smallestSizePrices(array_column($products, 'id'));
        foreach ($products as $p) {
            if (!isset($final[$p['id']])) continue;
            $this->assertSame($final[$p['id']], (float) $p['price'], "{$p['product_title']} ({$p['id']})");
        }
    }

    public function test_price_sort_and_filter_use_the_shown_price()
    {
        $sorted = array_map(fn ($p) => (float) $p['price'], $this->getJson('/api/web/products?sort_by=price_asc')->json('products'));
        $copy = $sorted;
        sort($copy);
        $this->assertSame($copy, $sorted);

        $mid = $sorted[intdiv(count($sorted), 2)];
        foreach ($this->getJson("/api/web/products?min_price=$mid&max_price=$mid")->json('products') as $p) {
            $this->assertEquals($mid, (float) $p['price']);
        }
    }
}
