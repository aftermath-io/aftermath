<?php

namespace Database\Factories\Tenant;

use App\Models\Tenant\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Tenant\Issue>
 */
class IssueFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'fingerprint' => hash('sha256', $this->faker->uuid()),
            'title' => $this->faker->sentence(),
            'type' => 'RuntimeException',
            'first_seen_at' => now(),
            'last_seen_at' => now(),
            'events_count' => 1,
        ];
    }
}
