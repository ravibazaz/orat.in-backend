<?php

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use Tests\Feature\Security\Concerns\CreatesShopData;
use Tests\TestCase;

/** Security fix #5: Google sign-in is verified with Google; Facebook sign-in is disabled. */
class SocialLoginTest extends TestCase
{
    use DatabaseTransactions, CreatesShopData;

    protected function fakeGoogle(array $tokenInfo, int $status = 200): void
    {
        Http::swap(new Factory);
        Http::fake([
            'oauth2.googleapis.com/*' => Http::response($tokenInfo, $status),
            'www.googleapis.com/*' => Http::response(['sub' => $tokenInfo['sub'] ?? '', 'name' => 'Google Name']),
        ]);
    }

    public function test_forged_or_foreign_google_tokens_are_rejected()
    {
        $victim = $this->makeUser();

        $this->fakeGoogle(['error' => 'invalid_token'], 400);
        $this->postJson('/api/web/login', ['logintype' => 'google', 'userDetailsg' => ['email' => $victim->email, 'access_token' => 'forged']])
            ->assertStatus(401)->assertJsonMissingPath('data.token');

        $this->postJson('/api/web/login', ['logintype' => 'google', 'userDetailsg' => ['email' => $victim->email, 'googleID' => '1']])
            ->assertStatus(401);

        $this->fakeGoogle(['aud' => 'another-app', 'sub' => '1', 'email' => $victim->email, 'email_verified' => 'true']);
        $this->postJson('/api/web/login', ['logintype' => 'google', 'userDetailsg' => ['access_token' => 't']])->assertStatus(401);

        $this->fakeGoogle(['aud' => config('services.google.client_id'), 'sub' => '1', 'email' => $victim->email, 'email_verified' => 'false']);
        $this->postJson('/api/web/login', ['logintype' => 'google', 'userDetailsg' => ['access_token' => 't']])->assertStatus(401);
    }

    public function test_verified_google_login_uses_googles_email_and_returns_token()
    {
        $email = 'google-' . uniqid() . '@example.test';
        $this->fakeGoogle(['aud' => config('services.google.client_id'), 'sub' => 'g-1', 'email' => $email, 'email_verified' => 'true']);

        $data = $this->postJson('/api/web/login', ['logintype' => 'google', 'userDetailsg' => ['access_token' => 't', 'email' => 'attacker@example.test']])
            ->assertOk()->json('data');

        $this->assertNotEmpty($data['token']);
        $this->assertSame($email, $data['user']['email']);
    }

    public function test_google_cannot_take_over_admin_email()
    {
        $admin = $this->makeUser('Admin');
        $this->fakeGoogle(['aud' => config('services.google.client_id'), 'sub' => 'g-2', 'email' => $admin->email, 'email_verified' => 'true']);
        $this->postJson('/api/web/login', ['logintype' => 'google', 'userDetailsg' => ['access_token' => 't']])->assertStatus(403);
    }

    public function test_facebook_login_is_disabled()
    {
        $victim = $this->makeUser();
        $this->postJson('/api/web/login', ['logintype' => 'facebook', 'userDetailsf' => ['email' => $victim->email, 'facebookID' => '1']])
            ->assertStatus(400);
    }

    public function test_password_login_returns_token()
    {
        $user = $this->makeUser();
        $this->postJson('/api/web/login', ['email' => $user->email, 'password' => 'Secret-Pass-123'])
            ->assertOk()->assertJsonStructure(['data' => ['token', 'user']]);
    }
}
