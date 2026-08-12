<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\ProvisionTenant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed a default tenant and a user within that tenant.
     */
    public function run(): void
    {
        $tenant = app(ProvisionTenant::class)->handle(
            domain: 'acme.aftermath.test',
            data: ['name' => 'Acme Ltd'],
            userEmail: 'admin@acme.aftermath.test',
            userPassword: 'password',
        );

        $this->command->info("Tenant created with ID: {$tenant->getTenantKey()}");
        $this->command->info("User created with email: admin@acme.aftermath.test");
        $this->command->info("User password: password");
        $this->command->info("You can log in to the tenant at: http://acme.aftermath.test/login");
    }
}
