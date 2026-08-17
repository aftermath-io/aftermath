<?php

namespace App\Handler;

use App\Enums\EventType;
use App\Handler\ExceptionEventHandler;
use App\Models\Tenant\Event;
use Carbon\Carbon;
use Illuminate\Support\Arr;

class ProcessIncomingEvent
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected ExceptionEventHandler $exceptionEventHandler
    ) {}

    /**
     * Handle the incoming event.
     */
    public function handle(string $dsn, array $message): void
    {
        $type = EventType::tryFrom($message['type'] ?? '');

        $tenant = $this->getTenantFromDsn($dsn);
        if (!$tenant) {
            logger()->warning('Invalid tenant received', [
                'dsn' => $dsn,
                'message' => $message,
            ]);

            return;
        }

        $project = $this->getProjectFromDsn($dsn, $tenant);
        if (!$project || !$type) {
            logger()->warning('Invalid event received', [
                'dsn' => $dsn,
                'message' => $message,
            ]);

            return;
        }

        match ($type) {
            EventType::Exception => $this->exceptionEventHandler->handle($tenant, $project, $message),
            default => $this->handleEvent($tenant, $project, $message),
        };
    }

    public function getTenantFromDsn(string $dsn): ?\App\Models\Tenant
    {
        $tenantId = explode(':', $dsn)[0] ?? null;

        if (!$tenantId) {
            return null;
        }

        return \App\Models\Tenant::find($tenantId);
    }

    public function getProjectFromDsn(string $dsn, \App\Models\Tenant $tenant): ?\App\Models\Tenant\Project
    {
        $projectId = explode(':', $dsn)[1] ?? null;

        if (!$projectId) {
            return null;
        }

        tenancy()->initialize($tenant);
        $project = \App\Models\Tenant\Project::find($projectId);
        tenancy()->end();

        return $project;
    }

    private function handleEvent(\App\Models\Tenant $tenant, \App\Models\Tenant\Project $project, array $message): void
    {
        tenancy()->initialize($tenant);

        Event::create([
            'type' => $message['type'] ?? 'unknown',
            'name' => Arr::get($message['payload'] ?? [], 'message') ?? 'Event',
            'payload' => $message['payload'] ?? [],
            'occurred_at' => Carbon::parse($message['timestamp']) ?? now(),
            'environment' => $message['environment'] ?? null,
            'project_id' => $project->id,
        ]);

        tenancy()->end();
    }
}
