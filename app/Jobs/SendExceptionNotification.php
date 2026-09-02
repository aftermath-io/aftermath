<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Tenant;
use App\Models\Tenant\Event;
use App\Models\Tenant\Issue;
use App\Models\Tenant\NotificationIntegration;
use App\Models\Tenant\Project;
use App\Services\NotificationDelivery;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendExceptionNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @var array<int, int>
     */
    public array $backoff = [60, 300, 900];

    public function __construct(
        public readonly string $tenantId,
        public readonly string $projectId,
        public readonly string $eventId,
        public readonly ?string $issueId,
        public readonly string $trigger,
    ) {}

    public function handle(NotificationDelivery $delivery): void
    {
        $tenant = Tenant::findOrFail($this->tenantId);
        tenancy()->initialize($tenant);

        try {
            $project = Project::findOrFail($this->projectId);
            $event = Event::findOrFail($this->eventId);
            $issue = $this->issueId ? Issue::findOrFail($this->issueId) : null;

            NotificationIntegration::query()
                ->where('project_id', $project->id)
                ->where('enabled', true)
                ->where($this->trigger === 'new_issue' ? 'notify_on_new_issue' : 'notify_on_exception_event', true)
                ->each(fn (NotificationIntegration $integration): mixed => $delivery->send(
                    $integration,
                    $this->trigger,
                    $project,
                    $event,
                    $issue,
                ));
        } finally {
            tenancy()->end();
        }
    }
}
