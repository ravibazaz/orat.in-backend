<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\admin\Designer;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Security\Concerns\CreatesShopData;
use Tests\TestCase;

/** A product can be assigned to several designers (products.designer_id = "12,15"). */
class MultipleDesignersTest extends TestCase
{
    use DatabaseTransactions, CreatesShopData;

    protected function makeDesigner(string $name): Designer
    {
        return Designer::create(['designer_name' => $name, 'designer_status' => 'publish']);
    }

    protected function makeProduct(?string $designerIds): Product
    {
        $product = new Product;
        $product->product_title = 'Multi Designer Test ' . Str::random(6);
        $product->product_short_description = 'Test product';
        $product->sku = 'TEST-' . Str::random(8);
        $product->prod_status = 'Published';
        $product->designer_id = $designerIds;
        $product->save();
        return $product;
    }

    protected function admin()
    {
        $admin = $this->makeUser('Admin');
        DB::table('role_managements')->insert(['user_id' => $admin->id, 'role_name' => 'Test', 'dashboards' => 1, 'products' => 1, 'status' => '0']);
        return $admin;
    }

    public function test_model_reads_designers_in_selected_order()
    {
        [$a, $b] = [$this->makeDesigner('Designer A'), $this->makeDesigner('Designer B')];
        $product = $this->makeProduct("{$b->id},{$a->id}");

        $this->assertSame([$b->id, $a->id], $product->designer_id_list);
        $this->assertSame(['Designer B', 'Designer A'], $product->designers_list->pluck('designer_name')->all());
        $this->assertSame([], $this->makeProduct(null)->designer_id_list);
    }

    public function test_admin_forms_offer_multiple_designers_and_preselect_them()
    {
        [$a, $b, $c] = [$this->makeDesigner('Designer A'), $this->makeDesigner('Designer B'), $this->makeDesigner('Designer C')];
        $product = $this->makeProduct("{$a->id},{$c->id}");
        $this->actingAs($this->admin());

        $add = $this->get('/admin/product/add')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/name="designer_id\[\]"[^>]*multiple/s', $add);

        $edit = $this->get("/admin/product/edit/{$product->id}")->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/name="designer_id\[\]"[^>]*multiple/s', $edit);
        $this->assertMatchesRegularExpression("/value=\"{$a->id}\"\\s+selected/", $edit);
        $this->assertMatchesRegularExpression("/value=\"{$c->id}\"\\s+selected/", $edit);
        $this->assertDoesNotMatchRegularExpression("/value=\"{$b->id}\"\\s+selected/", $edit);
    }

    public function test_admin_update_saves_several_designers()
    {
        [$a, $b] = [$this->makeDesigner('Designer A'), $this->makeDesigner('Designer B')];
        $product = $this->makeProduct(null);
        $this->actingAs($this->admin());

        $this->post("/admin/product/update_product_action/{$product->id}", [
            'product_title' => $product->product_title,
            'designer_id' => [$a->id, $b->id, $a->id], // duplicate is removed
        ]);
        $this->assertSame("{$a->id},{$b->id}", $product->fresh()->designer_id);

        $this->post("/admin/product/update_product_action/{$product->id}", ['product_title' => $product->product_title]);
        $this->assertNull($product->fresh()->designer_id, 'clearing all designers should save NULL');
    }

    public function test_shop_finds_the_product_under_each_designer()
    {
        [$a, $b, $other] = [$this->makeDesigner('Designer A'), $this->makeDesigner('Designer B'), $this->makeDesigner('Other')];
        $product = $this->makeProduct("{$a->id},{$b->id}");

        foreach ([$a, $b] as $designer) {
            $ids = collect($this->getJson("/api/web/products?designer_id={$designer->id}")->assertOk()->json('products'))->pluck('id');
            $this->assertTrue($ids->contains($product->id), "product missing under designer {$designer->designer_name}");
        }
        $ids = collect($this->getJson("/api/web/products?designer_id={$other->id}")->json('products'))->pluck('id');
        $this->assertFalse($ids->contains($product->id));
    }

    public function test_product_page_lists_all_designer_names()
    {
        [$a, $b] = [$this->makeDesigner('Designer A'), $this->makeDesigner('Designer B')];
        $product = $this->makeProduct("{$a->id},{$b->id}");

        $data = $this->getJson("/api/web/single-product/{$product->id}")->assertOk()->json('product');
        $this->assertSame('Designer A, Designer B', $data['designer_name']);
        $this->assertSame([$a->id, $b->id], array_column($data['designers'], 'id'));
    }

    public function test_existing_single_designer_products_still_work()
    {
        $a = $this->makeDesigner('Designer A');
        $product = $this->makeProduct((string) $a->id);

        $ids = collect($this->getJson("/api/web/products?designer_id={$a->id}")->json('products'))->pluck('id');
        $this->assertTrue($ids->contains($product->id));
        $this->assertSame('Designer A', $this->getJson("/api/web/single-product/{$product->id}")->json('product.designer_name'));
    }
}
