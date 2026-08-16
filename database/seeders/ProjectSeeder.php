<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all tenants
        $tenants = \App\Models\Tenant::all();

        foreach ($tenants as $tenant) {
            tenancy()->initialize($tenant);

            $projectId = \Illuminate\Support\Str::uuid();

            // Create 3 projects for each tenant
            \App\Models\Tenant\Project::factory()->create([
                'id' => $projectId,
                'dsn' =>  $tenant->id . ':' . $projectId,
            ]);

            tenancy()->end();
        }
    }
}
