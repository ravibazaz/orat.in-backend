<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** Product page "Available Colours": same design in other colours = published products with the same name. */
class ProductColorVariantsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_product_lists_its_other_colours()
    {
        $colours = $this->getJson('/api/web/single-product/matsya')->assertOk()->json('color_variants');
        $this->assertGreaterThan(1, count($colours));
        $current = array_values(array_filter($colours, fn ($c) => $c['current']));
        $this->assertCount(1, $current);
        $this->assertSame('matsya', $current[0]['product_slug']);
        foreach ($colours as $c) {
            $this->assertNotEmpty($c['product_slug']);
            $this->assertArrayHasKey('color_name', $c);
            $this->assertArrayHasKey('thumbnail', $c);
        }
    }

    public function test_unpublished_colours_are_hidden()
    {
        $colours = $this->getJson('/api/web/single-product/matsya')->assertOk()->json('color_variants');
        $ids = array_column($colours, 'id');
        $hidden = \App\Models\Product::whereIn('id', $ids)->where('prod_status', '!=', 'Published')->where('product_slug', '!=', 'matsya')->count();
        $this->assertSame(0, $hidden);
    }

    public function test_single_colour_product_has_no_colour_options()
    {
        $p = \App\Models\Product::where('prod_status', 'Published')
            ->whereRaw('UPPER(TRIM(product_title)) IN (SELECT t FROM (SELECT UPPER(TRIM(product_title)) t FROM products WHERE prod_status = "Published" GROUP BY t HAVING COUNT(*) = 1) x)')
            ->first();
        $this->assertNotNull($p);
        $this->assertSame([], $this->getJson('/api/web/single-product/' . $p->id)->assertOk()->json('color_variants'));
    }
}
