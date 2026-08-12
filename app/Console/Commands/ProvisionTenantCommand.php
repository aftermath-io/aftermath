<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\ProvisionTenant;
use Illuminate\Console\Command;

class ProvisionTenantCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:provision
        {domain : The tenant domain}
        {--name= : Optional tenant name}';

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

        $tenant = $provisionTenant->handle(
            domain: $domain,
            data: $data,
            userEmail: 'admin@' . $domain,
            userPassword: 'password'
        );

        $this->components->info("Provisioned tenant [{$tenant->getTenantKey()}] for [{$domain}].");
        $this->components->info("Created user [admin@{$domain}] with password [password].");
        $this->components->info("You can log in to the tenant at: http://{$domain}/login");

        return self::SUCCESS;
    }
}
