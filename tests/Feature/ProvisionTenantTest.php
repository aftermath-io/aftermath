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

            protected function createDatabase(Tenant $tenant): void
            {
                $this->databaseCreated = true;
            }

            protected function migrateDatabase(Tenant $tenant): void
            {
                $this->databaseMigrated = true;
            }
        };

        $tenant = $provisionTenant->handle(
            domain: 'acme.aftermath.test',
            data: ['name' => 'Acme Ltd'],
        );

        $this->assertTrue($provisionTenant->databaseCreated);
        $this->assertTrue($provisionTenant->databaseMigrated);
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
            $tenant->getTenantKey(),
        );
        $this->assertSame('Acme Ltd', $tenant->getAttribute('name'));
        $this->assertSame('acme.aftermath.test', $tenant->domains()->value('domain'));
    }

    public function test_it_creates_a_tenant_user_when_user_data_is_provided(): void
    {
        $provisionTenant = new class extends ProvisionTenant
        {
            public array $createdUserData = [];

            protected function createDatabase(Tenant $tenant): void
            {
                //
            }

            protected function migrateDatabase(Tenant $tenant): void
            {
                //
            }

            protected function createUser(Tenant $tenant, array $userData): void
            {
                $this->createdUserData = $userData;
            }
        };

        $userData = [
            'name' => 'Acme Tenant User',
            'email' => 'tenant@acme.aftermath.test',
            'password' => 'password',
        ];

        $provisionTenant->handle(
            domain: 'acme.aftermath.test',
            data: ['name' => 'Acme Ltd'],
            userData: $userData,
        );

        $this->assertSame($userData, $provisionTenant->createdUserData);
    }
}
