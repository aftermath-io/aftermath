<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Services\ProvisionTenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_form_is_available_on_a_central_domain(): void
    {
        $this->withoutVite()
            ->get('http://localhost/register')
            ->assertOk()
            ->assertSee('Create your workspace')
            ->assertSee('Workspace address')
            ->assertSee('Confirm password');
    }

    public function test_registration_provisions_a_tenant_and_initial_user(): void
    {
        $provisionTenant = Mockery::mock(ProvisionTenant::class);
        $provisionTenant
            ->shouldReceive('handle')
            ->once()
            ->withArgs(function (
                string $domain,
                string $email,
                array $data,
                string $password,
                string $name,
            ): bool {
                return $domain === 'acme.localhost'
                    && $data === ['name' => 'Acme Ltd']
                    && $email === 'admin@acme.test'
                    && $password === 'password'
                    && $name === 'Acme Admin';
            })
            ->andReturn(new Tenant);

        $this->app->instance(ProvisionTenant::class, $provisionTenant);

        $this->post('http://localhost:8080/register', [
            'tenant_name' => 'Acme Ltd',
            'subdomain' => 'Acme',
            'name' => 'Acme Admin',
            'email' => 'admin@acme.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect('http://acme.localhost:8080/login');
    }

    public function test_registration_requires_a_valid_workspace_address(): void
    {
        $this->from('http://localhost/register')
            ->post('http://localhost/register', [
                'tenant_name' => 'Acme Ltd',
                'subdomain' => 'not a domain',
                'name' => 'Acme Admin',
                'email' => 'admin@acme.test',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertRedirect('http://localhost/register')
            ->assertSessionHasErrors('subdomain');
    }
}
