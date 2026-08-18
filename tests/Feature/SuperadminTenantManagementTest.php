<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use App\Services\ProvisionTenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Mockery;
use Tests\TestCase;

class SuperadminTenantManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_authenticated_central_user_can_view_tenants(): void
    {
        $tenant = Tenant::factory()->create(['name' => 'Acme Ltd']);
        $tenant->createDomain('acme.localhost');

        $this->actingAs(User::factory()->create())
            ->withoutVite()
            ->get('http://localhost/superadmin/tenants')
            ->assertOk()
            ->assertSee('Acme Ltd')
            ->assertSee('acme.localhost');
    }

    public function test_creating_a_tenant_delegates_provisioning_to_the_service(): void
    {
        $createdTenant = new Tenant;
        $createdTenant->setAttribute('id', (string) Str::uuid());

        $provisionTenant = Mockery::mock(ProvisionTenant::class);
        $provisionTenant
            ->shouldReceive('handle')
            ->once()
            ->with(
                'acme.localhost',
                'owner@acme.test',
                ['name' => 'Acme Ltd'],
                'password',
                'Acme Owner',
            )
            ->andReturn($createdTenant);

        $this->app->instance(ProvisionTenant::class, $provisionTenant);

        $this->actingAs(User::factory()->create())
            ->post('http://localhost/superadmin/tenants', [
                'tenant_name' => 'Acme Ltd',
                'domain' => 'acme.localhost',
                'user_name' => 'Acme Owner',
                'user_email' => 'owner@acme.test',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertRedirect(route('superadmin.tenants.show', $createdTenant));
    }

    public function test_updating_a_tenant_updates_its_metadata_and_domain(): void
    {
        $tenant = Tenant::factory()->create(['name' => 'Acme Ltd']);
        $tenant->createDomain('acme.localhost');

        $this->actingAs(User::factory()->create())
            ->put("http://localhost/superadmin/tenants/{$tenant->getTenantKey()}", [
                'tenant_name' => 'Acme Incorporated',
                'domain' => 'acme-inc.localhost',
            ])
            ->assertRedirect(route('superadmin.tenants.show', $tenant));

        $this->assertSame('Acme Incorporated', $tenant->fresh()->getAttribute('name'));
        $this->assertSame('acme-inc.localhost', $tenant->domains()->value('domain'));
    }

    public function test_tenant_user_impersonation_tokens_are_created_in_the_central_database(): void
    {
        $tenant = Tenant::factory()->create();

        $token = tenancy()->impersonate($tenant, '42', '/', 'web');

        $this->assertDatabaseHas('tenant_user_impersonation_tokens', [
            'token' => $token->token,
            'tenant_id' => $tenant->getTenantKey(),
            'user_id' => '42',
            'auth_guard' => 'web',
            'redirect_url' => '/',
        ]);
    }
}
