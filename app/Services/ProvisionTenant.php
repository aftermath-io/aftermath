<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant;
use Stancl\Tenancy\Database\DatabaseManager;
use Stancl\Tenancy\Jobs\CreateDatabase;
use Stancl\Tenancy\Jobs\MigrateDatabase;

class ProvisionTenant
{
    /**
     * Create a central tenant record, provision its database, migrate it, and attach its domain.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(string $domain, array $data = [], string $userEmail, ?string $userPassword = null): Tenant
    {
        $tenant = Tenant::create($data);

        try {
            $this->createDatabase($tenant);
            $this->migrateDatabase($tenant);

            $tenant->createDomain($domain);

            $this->createUser($tenant, $userEmail, $userPassword);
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

    protected function createUser(Tenant $tenant, string $email, ?string $password = null): void
    {
        $tenant->run(function () use ($email, $password) {
            $user = new \App\Models\User();
            $user->email = $email;
            $user->password = bcrypt($password ?? \Illuminate\Support\Str::random(16));
            $user->save();
        });
    }
}
