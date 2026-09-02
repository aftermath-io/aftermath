<?php

declare(strict_types=1);

namespace App\Handler;

use App\Models\Tenant;
use App\Models\Tenant\Project;
use App\Services\PersistTrace;

class ProcessIncomingTrace
{
    public function __construct(private readonly PersistTrace $persistTrace) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function handle(string $dsn, array $payload): void
    {
        [$tenantId, $projectId] = array_pad(explode(':', $dsn, 2), 2, null);
        $tenant = $tenantId ? Tenant::find($tenantId) : null;

        if (! $tenant || ! $projectId) {
            $this->logInvalidTrace($dsn, $payload);

            return;
        }

        tenancy()->initialize($tenant);

        try {
            $project = Project::find($projectId);
        } finally {
            tenancy()->end();
        }

        if (! $project || ! $this->isValid($payload)) {
            $this->logInvalidTrace($dsn, $payload);

            return;
        }

        $this->persistTrace->handle($tenant, $project, $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function isValid(array $payload): bool
    {
        return isset($payload['trace_id'], $payload['started_at'], $payload['spans'])
            && is_string($payload['trace_id'])
            && is_numeric($payload['started_at'])
            && is_array($payload['spans']);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function logInvalidTrace(string $dsn, array $payload): void
    {
        logger()->warning('Invalid trace received', [
            'dsn' => $dsn,
            'payload' => $payload,
        ]);
    }
}
