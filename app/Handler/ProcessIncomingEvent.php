<?php

namespace App\Handler;

use App\Enums\EventType;
use App\Handler\ExceptionHandler;

class ProcessIncomingEvent
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private readonly ExceptionHandler $exceptionHandler,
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
            EventType::Exception => $this->exceptionHandler->handle($tenant, $project, $message),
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
}
