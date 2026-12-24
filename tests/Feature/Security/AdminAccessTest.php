<?php

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\Feature\Security\Concerns\CreatesShopData;
use Tests\TestCase;

/** Security fix #1: only "Admin" accounts may use the admin panel. */
class AdminAccessTest extends TestCase
{
    use DatabaseTransactions, CreatesShopData;

    public function test_guest_is_redirected_to_login()
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_customer_and_exhibition_users_are_blocked()
    {
        foreach (['customer', 'exhibition', 'vendor'] as $type) {
            $this->actingAs($this->makeUser($type))->get('/admin/dashboard')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function test_customer_cannot_log_in_to_admin_panel()
    {
        $user = $this->makeUser('customer');
        $this->post('/admin-login-action', ['email' => $user->email, 'password' => 'Secret-Pass-123'])->assertRedirect();
        $this->assertGuest();
    }

    public function test_admin_can_log_in_and_open_dashboard()
    {
        $admin = $this->makeUser('Admin');
        $admin->email = 'a' . substr(uniqid(), -8) . '@ex.test'; // admin login form allows max 25 characters
        $admin->save();
        // Admins created in Settings > Role Management always get a role row; the sidebar needs it.
        \DB::table('role_managements')->insert(['user_id' => $admin->id, 'role_name' => 'Test', 'dashboards' => 1, 'status' => '0']);

        $this->post('/admin-login-action', ['email' => $admin->email, 'password' => 'Secret-Pass-123'])->assertRedirect('admin/dashboard');
        $this->assertAuthenticatedAs($admin);
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_admin_login_is_rate_limited()
    {
        $email = 'nobody-' . uniqid() . '@example.test';
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin-login-action', ['email' => $email, 'password' => 'wrong-pass']);
        }
        $this->post('/admin-login-action', ['email' => $email, 'password' => 'wrong-pass'])->assertStatus(429);
    }
}
