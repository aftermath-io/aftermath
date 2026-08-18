<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Superadmin',
            'email' => 'superadmin@aftermath.test',
            'password' => 'password',
        ]);

        $this->command->info('Created Superadmin user: superadmin@aftermath.test / password');

        // Seed a default tenant and a user inside that tenant.
        $this->call(TenantSeeder::class);
        $this->call(ProjectSeeder::class);
    }
}
