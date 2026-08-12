<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
use Stancl\Tenancy\Database\DatabaseManager;
use Stancl\Tenancy\Jobs\CreateDatabase;
use Stancl\Tenancy\Jobs\MigrateDatabase;

class ProvisionTenant
{
    /**
     * Create a central tenant record, provision its database, migrate it, and attach its domain.
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $userData
     */
    public function handle(string $domain, array $data = [], array $userData = []): Tenant
    {
        $tenant = Tenant::create($data);

        try {
            $this->createDatabase($tenant);
            $this->migrateDatabase($tenant);

            $tenant->createDomain($domain);

            if ($userData !== []) {
                $this->createUser($tenant, $userData);
            }
        } catch (\Throwable $exception) {
            $tenant->delete();

            throw $exception;
        }

        return $tenant;
    }

    protected function createDatabase(Tenant $tenant): void
    {
        (new CreateDatabase($tenant))->handle(app(DatabaseManager::class));
    }

    protected function migrateDatabase(Tenant $tenant): void
    {
        (new MigrateDatabase($tenant))->handle();
    }

    /**
     * @param  array<string, mixed>  $userData
     */
    protected function createUser(Tenant $tenant, array $userData): void
    {
        tenancy()->initialize($tenant);

        try {
            User::create($userData);
        } finally {
            tenancy()->end();
        }
    }
}
