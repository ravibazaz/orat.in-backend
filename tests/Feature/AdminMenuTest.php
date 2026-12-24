<?php

namespace Tests\Feature;

use App\Models\Product;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Security\Concerns\CreatesShopData;
use Tests\TestCase;

/** Admin sidebar: the current page is highlighted and its group(s) are expanded. */
class AdminMenuTest extends TestCase
{
    use DatabaseTransactions, CreatesShopData;

    protected function loginAdmin(): void
    {
        $admin = $this->makeUser('Admin');
        $all = ['dashboards', 'banner', 'master_details', 'products', 'discount_on_cart', 'user_management', 'orders',
            'gift_cards_managements', 'coupons', 'book_appointments', 'reports', 'exihibitions', 'events', 'pearl_glory',
            'celebrity_closet', 'blog', 'role_managements', 'settings'];
        DB::table('role_managements')->insert(['user_id' => $admin->id, 'role_name' => 'Test', 'status' => '0'] + array_fill_keys($all, 1));
        $this->actingAs($admin);
    }

    /** @return array{active: string[], open: string[]} menu labels marked active / open */
    protected function menuState(string $url): array
    {
        $html = $this->get($url)->assertOk()->getContent();
        $dom = new DOMDocument;
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);
        $label = fn ($li) => trim($xpath->query('./a//div[contains(@class,"text-truncate")]', $li)->item(0)?->textContent ?? '');
        $has = fn ($c) => "//aside[@id='layout-menu']//li[contains(concat(' ', normalize-space(@class), ' '), ' menu-item ') and contains(concat(' ', normalize-space(@class), ' '), ' $c ')]";

        $state = ['active' => [], 'open' => []];
        foreach ($xpath->query($has('active')) as $li) {
            if (!str_contains(' ' . $li->getAttribute('class') . ' ', ' open ')) {
                $state['active'][] = $label($li);
            }
        }
        foreach ($xpath->query($has('open')) as $li) {
            $state['open'][] = $label($li);
        }
        return $state;
    }

    protected function assertMenu(string $url, string $activeItem, array $openGroups): void
    {
        $state = $this->menuState($url);
        $this->assertSame([$activeItem], $state['active'], "active item on $url");
        $this->assertSame($openGroups, $state['open'], "open groups on $url");
    }

    public function test_list_pages_highlight_their_menu_item()
    {
        $this->loginAdmin();
        $this->assertMenu('/admin/dashboard', 'Dashboards', []);
        $this->assertMenu('/admin/product/list', 'Product List', ['Products']);
        $this->assertMenu('/admin/product/add', 'Add Product', ['Products']);
        $this->assertMenu('/admin/product/designer', 'Designer', ['Master Details']);
        $this->assertMenu('/admin/product/size-charts-ui', 'Size Charts', ['Master Details']);
        $this->assertMenu('/admin/banner/subbannerlist', 'Sub Banner List', ['Banner']);
        $this->assertMenu('/admin/order/list', 'Order List', ['Orders']);
        $this->assertMenu('/admin/customer/list', 'All Customers', ['User Management']);
        $this->assertMenu('/admin/gift/orderedList', 'Ordered Gift Cards', ['Gift Cards Manage']);
        $this->assertMenu('/admin/discount/list', 'Coupon', []);
        $this->assertMenu('/admin/setting/cms', 'CMS', ['Settings']);
        $this->assertMenu('/admin/setting/roles', 'Roles management', []);
    }

    public function test_product_edit_page_is_not_confused_with_edits_list()
    {
        $this->loginAdmin();
        $product = new Product;
        $product->product_title = 'Menu test ' . Str::random(5);
        $product->sku = 'MENU-' . Str::random(6);
        $product->prod_status = 'Draft';
        $product->save();

        // admin/product/edit/{id} = editing a product; admin/product/edit = "Edits List" (master data)
        $this->assertMenu("/admin/product/edit/{$product->id}", 'Product List', ['Products']);
        $this->assertMenu('/admin/product/edit', 'Edits List', ['Master Details']);
    }

    public function test_nested_exhibition_menus_open_every_level()
    {
        $this->loginAdmin();
        $this->assertMenu('/admin/exhibition/order_list', 'Order List', ['Exhibition', 'Orders']);
        $this->assertMenu('/admin/exhibition/expense/staff', 'Staff', ['Exhibition', 'Exhibition Expense']);
        $this->assertMenu('/admin/exhibition/expense/others', 'Others', ['Exhibition', 'Exhibition Expense']);
        $this->assertMenu('/admin/setting/home-screen-image', 'Home Screen Image', ['Exhibition']);
    }

    public function test_sidebar_has_collapse_button_and_menu_css()
    {
        $this->loginAdmin();
        $html = $this->get('/admin/dashboard')->getContent();
        $this->assertStringContainsString('layout-menu-toggle menu-link', $html);
        $this->assertStringContainsString('public/assets/admin/css/admin-menu.css', $html);
        $this->assertFileExists(base_path('public/assets/admin/css/admin-menu.css'));
    }
}
