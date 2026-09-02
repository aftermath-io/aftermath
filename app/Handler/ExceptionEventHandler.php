<?php

namespace App\Handler;

use App\Models\Tenant;
use App\Models\Tenant\Event;
use App\Models\Tenant\Project;
use App\Jobs\SendExceptionNotification;
use App\Services\ExceptionIssueGrouper;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ExceptionEventHandler
{
    public function __construct(private readonly ExceptionIssueGrouper $issueGrouper) {}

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

        try {
            $payload = $this->normalizePayload($message);
            $name = Arr::get($payload, 'exception.values.0.message') ?: 'Exception';
            $occurredAt = Carbon::parse($message['timestamp'] ?? now());

            DB::transaction(function () use ($tenant, $project, $message, $payload, $name, $occurredAt): void {
                $groupedIssue = $this->issueGrouper->group($project, $payload, $occurredAt);

                $event = Event::create([
                    'type' => $message['type'] ?? 'exception',
                    'name' => $name,
                    'payload' => $payload,
                    'occurred_at' => $occurredAt,
                    'environment' => $message['environment'] ?? null,
                    'project_id' => $project->id,
                    'issue_id' => $groupedIssue->issue->id,
                    'trace_id' => $message['trace_id'] ?? null,
                ]);

                SendExceptionNotification::dispatch(
                    $tenant->id,
                    $project->id,
                    $event->id,
                    $groupedIssue->issue->id,
                    'exception_event',
                )->afterCommit();

                if ($groupedIssue->wasCreated) {
                    SendExceptionNotification::dispatch(
                        $tenant->id,
                        $project->id,
                        $event->id,
                        $groupedIssue->issue->id,
                        'new_issue',
                    )->afterCommit();
                }
            });
        } finally {
            tenancy()->end();
        }

        logger()->debug('Exception event handled successfully', [
            'tenant' => $tenant->id,
            'project' => $project->id,
            'name' => $name,
            'occurred_at' => Carbon::parse($message['timestamp']) ?? now(),
            'trace_id' => $message['trace_id'] ?? null,
        ]);
    }

    /**
     * Persist only the documented ingestion contract, not arbitrary source payload fields.
     *
     * @return array{level: mixed, exception: array{values: array<int, array<string, mixed>>}, metadata: array}
     */
    private function normalizePayload(array $message): array
    {
        $payload = Arr::get($message, 'payload', []);
        $payload = is_array($payload) ? $payload : [];
        $values = Arr::get($payload, 'exception.values', []);
        $values = is_array($values) ? $values : [];

        return [
            'level' => Arr::get($payload, 'level', 'error'),
            'exception' => [
                'values' => array_values(array_map(
                    fn (array $exception): array => $this->normalizeException($exception),
                    array_filter($values, 'is_array'),
                )),
            ],
            'metadata' => is_array(Arr::get($payload, 'metadata'))
                ? Arr::get($payload, 'metadata')
                : [],
        ];
    }

    /**
     * @return array{type: mixed, message: mixed, mechanism: mixed, handled: mixed, stacktrace: array<int, array<string, mixed>>}
     */
    private function normalizeException(array $exception): array
    {
        $frames = Arr::get($exception, 'stacktrace.frames', Arr::get($exception, 'stacktrace', []));
        $frames = is_array($frames) ? $frames : [];

        return [
            'type' => Arr::get($exception, 'type', 'Error'),
            'message' => Arr::get($exception, 'message'),
            'mechanism' => is_array(Arr::get($exception, 'mechanism'))
                ? Arr::get($exception, 'mechanism')
                : null,
            'handled' => Arr::get($exception, 'handled', Arr::get($exception, 'mechanism.handled')),
            'stacktrace' => array_values(array_map(
                fn (array $frame): array => $this->normalizeFrame($frame),
                array_filter($frames, 'is_array'),
            )),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function normalizeFrame(array $frame): array
    {
        return Arr::only($frame, [
            'file',
            'function',
            'module',
            'line',
            'column',
            'in_app',
            'context_line',
            'pre_context',
            'post_context',
            'variables',
        ]);
    }
}
