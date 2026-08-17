<?php

namespace App\Handler;

use App\Models\Tenant\Event;
use App\Models\Tenant\Project;
use App\Models\Tenant;
use Illuminate\Support\Arr;

class ExceptionEventHandler
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the exception event.
     */
    public function handle(Tenant $tenant, Project $project, array $message): void
    {
        logger()->debug('Handling exception event', [
            'tenant' => $tenant->id,
            'project' => $project->id,
            'message' => $message,
        ]);

        tenancy()->initialize($tenant);

        $name = Arr::get($message, 'payload.exception.message', 'Exception');

        Event::create([
            'type' => $message['type'] ?? 'exception',
            'name' => $name,
            'payload' => $message['payload'] ?? [],
            'occurred_at' => $message['timestamp'] ?? now(),
            'environment' => $message['environment'] ?? null,
            'project_id' => $project->id,
        ]);

        tenancy()->end();

        logger()->debug('Exception event handled successfully', [
            'tenant' => $tenant->id,
            'project' => $project->id,
            'name' => $name,
            'occurred_at' => $message['timestamp'] ?? now(),
        ]);
    }
}
