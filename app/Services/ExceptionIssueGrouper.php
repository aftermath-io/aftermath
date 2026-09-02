<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant\Issue;
use App\Models\Tenant\Project;
use Carbon\CarbonInterface;
use Illuminate\Support\Arr;

final class ExceptionIssueGrouper
{
    /**
     * @param array<string, mixed> $payload
     */
    public function group(Project $project, array $payload, CarbonInterface $occurredAt): GroupedIssue
    {
        $exception = Arr::get($payload, 'exception.values.0', []);
        $exception = is_array($exception) ? $exception : [];
        $type = (string) Arr::get($exception, 'type', 'Error');
        $title = (string) (Arr::get($exception, 'message') ?: $type);

        $issue = Issue::query()->firstOrCreate(
            [
                'project_id' => $project->id,
                'fingerprint' => $this->fingerprint($exception),
            ],
            [
                'title' => $title,
                'type' => $type,
                'first_seen_at' => $occurredAt,
                'last_seen_at' => $occurredAt,
                'events_count' => 0,
            ],
        );

        $wasCreated = $issue->wasRecentlyCreated;
        $issue->increment('events_count');

        if ($issue->first_seen_at->greaterThan($occurredAt)) {
            $issue->first_seen_at = $occurredAt;
        }

        if ($issue->last_seen_at->lessThan($occurredAt)) {
            $issue->last_seen_at = $occurredAt;
        }

        if ($issue->isDirty()) {
            $issue->save();
        }

        return new GroupedIssue($issue, $wasCreated);
    }

    /**
     * Match exceptions by class and their most relevant stack frame. The message
     * is intentionally excluded because it commonly contains variable data.
     *
     * @param array<string, mixed> $exception
     */
    public function fingerprint(array $exception): string
    {
        $frames = Arr::get($exception, 'stacktrace', []);
        $frames = is_array($frames) ? $frames : [];
        $frame = $this->relevantFrame($frames);

        return hash('sha256', json_encode([
            'type' => Arr::get($exception, 'type', 'Error'),
            'frame' => [
                'file' => Arr::get($frame, 'file'),
                'module' => Arr::get($frame, 'module'),
                'function' => Arr::get($frame, 'function'),
            ],
        ], JSON_THROW_ON_ERROR));
    }

    /**
     * @param array<array-key, mixed> $frames
     * @return array<string, mixed>
     */
    private function relevantFrame(array $frames): array
    {
        $firstFrame = null;

        foreach ($frames as $frame) {
            if (! is_array($frame)) {
                continue;
            }

            $firstFrame ??= $frame;

            if (Arr::get($frame, 'in_app') === true) {
                return $frame;
            }
        }

        return $firstFrame ?? [];
    }
}
