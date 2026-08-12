<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Services\ProvisionTenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Mockery;
use Tests\TestCase;

class ProvisionTenantCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_passes_provided_user_details_to_the_provisioning_service(): void
    {
        $tenant = Tenant::make([
            'id' => (string) Str::uuid(),
            'name' => 'Acme Ltd',
        ]);

        $provisionTenant = Mockery::mock(ProvisionTenant::class);
        $provisionTenant
            ->shouldReceive('handle')
            ->once()
            ->withArgs(function (string $domain, array $data, array $userData): bool {
                return $domain === 'acme.aftermath.test'
                    && $data === ['name' => 'Acme Ltd']
                    && $userData === [
                        'name' => 'Jane Doe',
                        'email' => 'jane@example.com',
                        'password' => 'secret-password',
                    ];
            })
            ->andReturn($tenant);

        $this->app->instance(ProvisionTenant::class, $provisionTenant);

        $this->artisan('tenant:provision', [
            'domain' => 'acme.aftermath.test',
            '--name' => 'Acme Ltd',
            '--user-name' => 'Jane Doe',
            '--user-email' => 'jane@example.com',
            '--user-password' => 'secret-password',
        ])->assertSuccessful();
    }

    public function test_it_generates_missing_user_details_for_the_provisioning_service(): void
    {
        $tenant = Tenant::make([
            'id' => (string) Str::uuid(),
            'name' => 'Acme Ltd',
        ]);

        $provisionTenant = Mockery::mock(ProvisionTenant::class);
        $provisionTenant
            ->shouldReceive('handle')
            ->once()
            ->withArgs(function (string $domain, array $data, array $userData): bool {
                return $domain === 'acme.aftermath.test'
                    && $data === ['name' => 'Acme Ltd']
                    && filled($userData['name'] ?? null)
                    && filled($userData['email'] ?? null)
                    && filled($userData['password'] ?? null)
                    && filter_var($userData['email'], FILTER_VALIDATE_EMAIL) !== false;
            })
            ->andReturn($tenant);

        $this->app->instance(ProvisionTenant::class, $provisionTenant);

        $this->artisan('tenant:provision', [
            'domain' => 'acme.aftermath.test',
            '--name' => 'Acme Ltd',
        ])->assertSuccessful();
    }
}
