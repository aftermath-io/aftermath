<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use Tests\TestCase;

class TenantLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_login_page_is_available(): void
    {
        $this->withoutVite();

        $response = $this
            ->withoutMiddleware([
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
                PreventRequestForgery::class,
            ])
            ->get('http://acme.aftermath.test/login');

        $response
            ->assertOk()
            ->assertSee('Sign in')
            ->assertSee('Forgot your password?');
    }

    public function test_an_unauthenticated_tenant_user_is_redirected_to_login(): void
    {
        $response = $this
            ->withoutMiddleware([
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
                PreventRequestForgery::class,
            ])
            ->get('http://acme.aftermath.test/');

        $response->assertRedirect();
        $this->assertSame('/login', parse_url($response->headers->get('Location'), PHP_URL_PATH));
    }

    public function test_a_tenant_user_can_log_in_and_is_redirected_to_the_tenant_home(): void
    {
        $user = User::factory()->create([
            'email' => 'tenant@example.com',
            'password' => 'password',
        ]);

        $response = $this
            ->withoutMiddleware([
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
                PreventRequestForgery::class,
            ])
            ->post('http://acme.aftermath.test/login', [
                'email' => 'tenant@example.com',
                'password' => 'password',
            ]);

        $response->assertRedirect();
        $this->assertContains(
            parse_url($response->headers->get('Location'), PHP_URL_PATH),
            [null, '/'],
        );
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'tenant@example.com',
            'password' => 'password',
        ]);

        $response = $this
            ->from('http://acme.aftermath.test/login')
            ->withoutMiddleware([
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
                PreventRequestForgery::class,
            ])
            ->post('http://acme.aftermath.test/login', [
                'email' => 'tenant@example.com',
                'password' => 'incorrect-password',
            ]);

        $response
            ->assertRedirect()
            ->assertSessionHasErrors('email');
        $this->assertSame('/login', parse_url($response->headers->get('Location'), PHP_URL_PATH));
        $this->assertGuest();
    }

    public function test_a_tenant_user_can_update_their_password(): void
    {
        $user = User::factory()->create([
            'password' => 'current-password',
        ]);

        $response = $this
            ->actingAs($user)
            ->withoutMiddleware([
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
                PreventRequestForgery::class,
            ])
            ->put('http://acme.aftermath.test/password', [
                'current_password' => 'current-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response->assertRedirect('/password');
        $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
    }

    public function test_a_tenant_user_can_reset_their_password(): void
    {
        $user = User::factory()->create([
            'email' => 'tenant@example.com',
            'password' => 'current-password',
        ]);
        $token = Password::broker()->createToken($user);

        $response = $this
            ->withoutMiddleware([
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
                PreventRequestForgery::class,
            ])
            ->post('http://acme.aftermath.test/reset-password', [
                'token' => $token,
                'email' => 'tenant@example.com',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response->assertRedirect('/login');
        $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
    }

    public function test_a_tenant_user_can_request_a_password_reset_link(): void
    {
        $user = User::factory()->create([
            'email' => 'tenant@example.com',
        ]);
        Notification::fake();

        $response = $this
            ->from('http://acme.aftermath.test/forgot-password')
            ->withoutMiddleware([
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
                PreventRequestForgery::class,
            ])
            ->post('http://acme.aftermath.test/forgot-password', [
                'email' => 'tenant@example.com',
            ]);

        $response
            ->assertRedirect('/forgot-password')
            ->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_a_tenant_user_can_invite_a_new_user(): void
    {
        Notification::fake();

        $response = $this
            ->actingAs(User::factory()->create())
            ->withoutMiddleware([
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
                PreventRequestForgery::class,
            ])
            ->post('http://acme.aftermath.test/users/invite', [
                'name' => 'Invited User',
                'email' => 'invited@example.com',
            ]);

        $response
            ->assertRedirect('/users')
            ->assertSessionHas('status', 'Invitation sent.');

        $invitedUser = User::query()->where('email', 'invited@example.com')->firstOrFail();
        $this->assertSame('Invited User', $invitedUser->name);
        Notification::assertSentTo($invitedUser, ResetPassword::class);
    }

    public function test_a_tenant_user_can_view_all_tenant_users(): void
    {
        $user = User::factory()->create([
            'name' => 'Tenant User',
            'email' => 'tenant@example.com',
        ]);

        $this
            ->actingAs($user)
            ->withoutVite()
            ->withoutMiddleware([
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
            ])
            ->get('http://acme.aftermath.test/users')
            ->assertOk()
            ->assertSee('Tenant User')
            ->assertSee('tenant@example.com')
            ->assertSee('Invite user');
    }
}
