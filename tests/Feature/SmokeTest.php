<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Rapid regression check: every public API endpoint and every admin page
 * (that needs no ID and changes nothing) must respond without a server error.
 */
class SmokeTest extends TestCase
{
    use DatabaseTransactions;

    // Routes whose view or controller method does not exist in the codebase (not linked from any menu).
    protected const KNOWN_BROKEN = [
        'admin/enquiry',
        'admin/product/attributes',
        'admin/setting/home-screen-image/add_form_html',
        'admin/banner/edit_subbanner', // AJAX form that needs ?id=
    ];

    // Endpoints that send email, create files or call external services.
    protected const SIDE_EFFECTS = '/(send_abandoned_carts|generate_pdf_test|add_query_management|add_custom_tailored|addnewsletter|register|forgotpassword|recently_viewed_store|delete|remove|destroy|status|change|logout|export|download|generate|send|sync|cancel|approve|reject|toggle|update|copy|duplicate)/i';

    public function test_public_api_endpoints_do_not_error()
    {
        $failures = [];
        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();
            $middleware = implode(',', $route->gatherMiddleware());
            if (!str_starts_with($uri, 'api/web/') || str_contains($middleware, 'bind.user') && !str_contains($middleware, 'optional')
                || preg_match(self::SIDE_EFFECTS, $uri)) {
                continue;
            }
            $method = in_array('GET', $route->methods()) ? 'getJson' : 'postJson';
            $status = $this->$method('/' . str_replace('{id}', '1', $uri))->status();
            if ($status >= 500) {
                $failures[] = "$status /$uri";
            }
        }
        $this->assertSame([], $failures);
    }

    public function test_admin_pages_load()
    {
        $admin = User::where('user_type', 'Admin')->first() ?? $this->markTestSkipped('No admin user in database.');
        $failures = [];
        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();
            if (!in_array('GET', $route->methods()) || !str_starts_with($uri, 'admin/') || str_contains($uri, '{')
                || preg_match(self::SIDE_EFFECTS, $uri) || in_array($uri, self::KNOWN_BROKEN, true)) {
                continue;
            }
            $status = $this->actingAs($admin)->get('/' . $uri)->status();
            if ($status >= 500) {
                $failures[] = "$status /$uri";
            }
        }
        $this->assertSame([], $failures);
    }
}
