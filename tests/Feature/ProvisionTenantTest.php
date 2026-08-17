<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Services\ProvisionTenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProvisionTenantTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_tenant_database_migrates_it_and_assigns_its_domain(): void
    {
        $provisionTenant = new class extends ProvisionTenant
        {
            public bool $databaseCreated = false;

            public bool $databaseMigrated = false;

            public ?string $userName = null;

            protected function createDatabase(Tenant $tenant): void
            {
                $this->databaseCreated = true;
            }

            protected function migrateDatabase(Tenant $tenant): void
            {
                $this->databaseMigrated = true;
            }

            protected function createUser(Tenant $tenant, string $email, ?string $password = null, ?string $name = null): void
            {
                $this->userName = $name;
            }
        };

        $tenant = $provisionTenant->handle(
            domain: 'acme.aftermath.test',
            data: ['name' => 'Acme Ltd'],
            userEmail: 'admin@acme.aftermath.test',
            userName: 'Acme Admin',
        );

        $this->assertTrue($provisionTenant->databaseCreated);
        $this->assertTrue($provisionTenant->databaseMigrated);
        $this->assertSame('Acme Admin', $provisionTenant->userName);
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
            $tenant->getTenantKey(),
        );
        $this->assertSame('Acme Ltd', $tenant->getAttribute('name'));
        $this->assertSame('acme.aftermath.test', $tenant->domains()->value('domain'));
    }
}
