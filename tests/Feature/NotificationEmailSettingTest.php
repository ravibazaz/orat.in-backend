<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** Admin → Settings → Notification: where new-order / new-registration emails go (sales@orat.in). */
class NotificationEmailSettingTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): User
    {
        return User::where('user_type', 'Admin')->first() ?? $this->markTestSkipped('No admin user in database.');
    }

    public function test_default_is_sales_and_admin_page_shows_it()
    {
        $this->assertSame(['sales@orat.in'], AppSetting::adminNotificationEmails());
        $this->actingAs($this->admin())->get('/admin/setting/notification')
            ->assertOk()
            ->assertSee('name="notification_email"', false)
            ->assertSee('sales@orat.in');
    }

    public function test_admin_can_change_it_and_bad_addresses_are_refused()
    {
        $this->actingAs($this->admin())->post('/admin/setting/notification', ['notification_email' => 'sales@orat.in, owner@orat.in'])
            ->assertRedirect('admin/setting/notification');
        $this->assertSame(['sales@orat.in', 'owner@orat.in'], AppSetting::adminNotificationEmails());

        $this->actingAs($this->admin())->post('/admin/setting/notification', ['notification_email' => 'sales@orat'])
            ->assertSessionHasErrors('notification_email');
        $this->assertSame(['sales@orat.in', 'owner@orat.in'], AppSetting::adminNotificationEmails(), 'unchanged after a bad value');
    }

    public function test_new_registration_notifies_the_configured_address()
    {
        config(['mail.default' => 'array', 'mail.admin_address' => 'old-env-address@example.com']);
        $email = 'notify-test-' . uniqid() . '@example.com';

        $this->postJson('/api/web/register', [
            'name' => 'Notify Test', 'email' => $email, 'password' => 'Secret123!', 'c_password' => 'Secret123!',
        ])->assertOk();

        $sent = app('mailer')->getSymfonyTransport()->messages();
        $to = [];
        foreach ($sent as $m) {
            foreach ($m->getOriginalMessage()->getTo() as $address) $to[] = $address->getAddress();
        }
        $this->assertContains('sales@orat.in', $to, 'admin copy goes to the admin setting');
        $this->assertNotContains('old-env-address@example.com', $to, '.env address only used when the setting is empty');
        $this->assertContains($email, $to, 'customer still gets their own email');

        User::where('email', $email)->forceDelete();
    }
}
