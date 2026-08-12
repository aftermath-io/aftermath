<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\ProvisionTenant;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ProvisionTenantCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:provision
        {domain : The tenant domain}
        {--name= : Optional tenant name}
        {--user-name= : Optional tenant user name}
        {--user-email= : Optional tenant user email}
        {--user-password= : Optional tenant user password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a tenant, its database, and its domain';

    public function handle(ProvisionTenant $provisionTenant): int
    {
        $domain = (string) $this->argument('domain');
        $name = $this->option('name');
        $data = $name === null ? [] : ['name' => $name];
        $userData = $this->tenantUserData();

        $tenant = $provisionTenant->handle(
            domain: $domain,
            data: $data,
            userData: $userData,
        );

        $this->components->info("Provisioned tenant [{$tenant->getTenantKey()}] for [{$domain}].");
        $this->line("Tenant user name: {$userData['name']}");
        $this->line("Tenant user email: {$userData['email']}");

        if (! $this->hasProvidedUserPassword()) {
            $this->line("Generated tenant user password: {$userData['password']}");
        }

        return self::SUCCESS;
    }

    /**
     * @return array{name: string, email: string, password: string}
     */
    protected function tenantUserData(): array
    {
        $name = $this->option('user-name');
        $email = $this->option('user-email');
        $password = $this->option('user-password');

        return [
            'name' => is_string($name) && $name !== '' ? $name : fake()->name(),
            'email' => is_string($email) && $email !== '' ? $email : fake()->unique()->safeEmail(),
            'password' => is_string($password) && $password !== '' ? $password : Str::password(16),
        ];
    }

    protected function hasProvidedUserPassword(): bool
    {
        $password = $this->option('user-password');

        return is_string($password) && $password !== '';
    }
}
