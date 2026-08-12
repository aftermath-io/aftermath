<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertSee('Sign in');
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
}
