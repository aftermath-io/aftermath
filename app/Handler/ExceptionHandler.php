<?php

namespace App\Handler;

use Illuminate\Support\Arr;
use App\Handler\EventHandler;
use App\Models\Tenant\Event;
use App\Models\Tenant;
use App\Models\Tenant\Project;
use App\Enums\EventType;

class ExceptionHandler implements EventHandler
{
    public function handle(Tenant $tenant, Project $project, array $message): void
    {
        tenancy()->initialize($tenant);

        Event::create([
            'type' => EventType::Exception->value,
            'payload' => Arr::get($message, 'payload'),
            'occurred_at' => Arr::get($message, 'timestamp', now()),
            'environment' => Arr::get($message, 'environment'),
            'project_id' => $project->id,
        ]);

        tenancy()->end();
    }
}
