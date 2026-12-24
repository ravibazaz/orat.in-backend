<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Mobile filter sheet: counts per listing (Pernia style) and filters that stay inside the page context. */
class ProductFilterCountsTest extends TestCase
{
    use DatabaseTransactions;

    private function listingIds(string $query): array
    {
        return array_column($this->getJson('/api/web/products?' . $query)->assertOk()->json('products'), 'id');
    }

    public function test_counts_match_the_listing_they_would_produce()
    {
        $counts = $this->getJson('/api/web/products-filter-counts?campaign_id=2')->assertOk()->json('data');
        $this->assertSame(count($this->listingIds('campaign_id=2')), $counts['total']);

        // every colour / size / category count equals the products that filter would list
        foreach (['colors' => 'color_ids', 'sizes' => 'size_ids', 'categories' => 'category_ids'] as $group => $param) {
            $this->assertNotEmpty($counts[$group], "$group counts");
            foreach (array_slice($counts[$group], 0, 3, true) as $id => $n) {
                $this->assertSame($n, count($this->listingIds("campaign_id=2&$param=$id")), "$group $id");
            }
        }
        $this->assertSame($counts['ready_to_ship'], count($this->listingIds('campaign_id=2&ready_to_ship=1')));
        $this->assertLessThanOrEqual($counts['price']['max'], $counts['price']['min'] ?? 0);
    }

    public function test_a_facet_ignores_its_own_selection_but_follows_the_others()
    {
        $colorId = (int) array_key_first($this->getJson('/api/web/products-filter-counts?campaign_id=2')->json('data.colors'));
        $all = $this->getJson('/api/web/products-filter-counts?campaign_id=2')->json('data');
        $picked = $this->getJson("/api/web/products-filter-counts?campaign_id=2&color_ids=$colorId")->json('data');

        $this->assertEquals($all['colors'], $picked['colors'], 'colour counts unchanged by ticking a colour');
        $this->assertSame(count($this->listingIds("campaign_id=2&color_ids=$colorId")), $picked['total']);
        foreach ($picked['categories'] as $id => $n) {
            $this->assertLessThanOrEqual($all['categories'][$id], $n, 'categories narrowed by the colour');
        }
    }

    public function test_filters_stay_inside_the_page_context()
    {
        // used to ignore designer/occasion/ready-to-ship as soon as a size, colour or category was ticked
        $designer = DB::table('products')->where('prod_status', 'Published')->where('designer_id', '!=', '')->value('designer_id');
        $designerId = (int) explode(',', $designer)[0];
        $inDesigner = $this->listingIds("designer_id=$designerId");
        $sized = $this->listingIds("designer_id=$designerId&size_ids=1-2-3-4-5");
        $this->assertEmpty(array_diff($sized, $inDesigner), 'size filter keeps the designer');

        $rts = $this->listingIds('campaign_id=2&ready_to_ship=1&category_ids=22');
        $this->assertNotEmpty($rts);
        $notReady = DB::table('products')->whereIn('id', $rts)->where('readytoship_enable', '!=', '1')->count();
        $this->assertSame(0, $notReady, 'ready to ship still applies with a category ticked');
    }
}
