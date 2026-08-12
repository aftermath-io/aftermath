<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use App\Services\ProvisionTenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class TenantAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_tenants_are_redirected_to_the_login_page_from_the_root_route(): void
    {
        $this->createTenant();

        $this->withServerVariables(['HTTP_HOST' => 'acme.aftermath.test'])
            ->get('/')
            ->assertRedirect('/login');
    }

    public function test_guest_tenants_are_redirected_to_the_login_page_from_the_dashboard_route(): void
    {
        $this->createTenant();

        $this->withServerVariables(['HTTP_HOST' => 'acme.aftermath.test'])
            ->get('/dashboard')
            ->assertRedirect('/login');
    }

    public function test_tenant_user_can_log_in_and_reach_the_default_page(): void
    {
        $tenant = $this->createTenant();

        $this->createTenantUser($tenant, [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'secret-password',
        ]);

        $this->withServerVariables(['HTTP_HOST' => 'acme.aftermath.test'])
            ->post('/login', [
                'email' => 'jane@example.com',
                'password' => 'secret-password',
            ])
            ->assertRedirect('/dashboard');

        $this->withServerVariables(['HTTP_HOST' => 'acme.aftermath.test'])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Acme Ltd');
    }

    protected function createTenant(): Tenant
    {
        $tenant = (new class extends ProvisionTenant
        {
            protected function createDatabase(Tenant $tenant): void
            {
                //
            }

            protected function migrateDatabase(Tenant $tenant): void
            {
                //
            }
        })->handle(
            domain: 'acme.aftermath.test',
            data: ['name' => 'Acme Ltd'],
        );

        tenancy()->initialize($tenant);

        try {
            Artisan::call('migrate', [
                '--database' => 'tenant',
                '--path' => database_path('migrations/tenant'),
                '--realpath' => true,
                '--force' => true,
            ]);
        } finally {
            tenancy()->end();
        }

        return $tenant;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function createTenantUser(Tenant $tenant, array $attributes): User
    {
        tenancy()->initialize($tenant);

        try {
            return User::create($attributes);
        } finally {
            tenancy()->end();
        }
    }
}
