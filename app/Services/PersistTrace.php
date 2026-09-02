<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant;
use App\Models\Tenant\Project;
use App\Models\Tenant\Trace;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class PersistTrace
{
    /**
     * @param  array{trace_id: string, started_at: numeric, spans: array<int, array{span_id: string, parent_span_id?: string|null, name: string, kind: string, status: string, started_at: numeric, finished_at?: numeric|null, attributes?: array<mixed>|null}>}  $payload
     */
    public function handle(Tenant $tenant, Project $project, array $payload): void
    {
        tenancy()->initialize($tenant);

        try {
            DB::transaction(function () use ($project, $payload): void {
                $trace = Trace::query()->updateOrCreate(
                    ['id' => $payload['trace_id']],
                    [
                        'project_id' => $project->id,
                        'started_at' => $this->timestamp($payload['started_at']),
                    ],
                );

                $trace->spans()->delete();
                $trace->spans()->createMany(array_map(
                    fn (array $span): array => [
                        'id' => $span['span_id'],
                        'parent_span_id' => $span['parent_span_id'] ?? null,
                        'name' => $span['name'],
                        'kind' => $span['kind'],
                        'status' => $span['status'],
                        'started_at' => $this->timestamp($span['started_at']),
                        'finished_at' => isset($span['finished_at'])
                            ? $this->timestamp($span['finished_at'])
                            : null,
                        'attributes' => $span['attributes'] ?? null,
                    ],
                    $payload['spans'],
                ));
            });
        } finally {
            tenancy()->end();
        }
    }

    private function timestamp(int|float|string $timestamp): CarbonImmutable
    {
        return CarbonImmutable::createFromTimestampUTC((float) $timestamp);
    }
}
