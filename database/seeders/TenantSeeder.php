<?php

namespace Database\Seeders;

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
        app(ProvisionTenant::class)->handle(
            domain: 'acme.aftermath.test',
            data: ['name' => 'Acme Ltd'],
            userData: [
                'name' => 'Acme Tenant User',
                'email' => 'tenant@acme.aftermath.test',
                'password' => 'password',
            ],
        );
    }
}
