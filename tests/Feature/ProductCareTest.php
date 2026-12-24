<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** Product page "Care" text: edited per product in admin, sent by the product API. */
class ProductCareTest extends TestCase
{
    use DatabaseTransactions;

    public function test_api_returns_the_products_own_care_text()
    {
        $product = Product::where('product_slug', 'swara')->firstOrFail();
        $product->update(['care' => "Dry clean only.\nStore in the fabric bag."]);

        $this->getJson('/api/web/single-product/swara')
            ->assertOk()
            ->assertJsonPath('product.care', "Dry clean only.\nStore in the fabric bag.");
    }

    public function test_admin_add_and_edit_forms_have_the_care_box()
    {
        $admin = User::where('user_type', 'Admin')->first() ?? $this->markTestSkipped('No admin user in database.');
        $product = Product::where('product_slug', 'swara')->firstOrFail();
        $product->update(['care' => 'Hand wash cold']);

        $this->actingAs($admin)->get('/admin/product/edit/' . $product->id)
            ->assertOk()
            ->assertSee('name="care"', false)
            ->assertSee('Hand wash cold');

        // new products start with the standard text
        $add = collect(app('router')->getRoutes()->getRoutes())
            ->first(fn ($r) => in_array('GET', $r->methods()) && str_contains($r->getActionName(), 'ProductController@') && preg_match('#^admin/product/add#', $r->uri()));
        $this->assertNotNull($add, 'admin add-product route');
        $this->actingAs($admin)->get('/' . $add->uri())
            ->assertOk()
            ->assertSee('name="care"', false)
            ->assertSee('professional hydrocarbon dry clean only', false);
    }

    public function test_existing_products_kept_the_previous_text()
    {
        $this->assertSame(0, Product::whereNull('care')->count());
    }
}
