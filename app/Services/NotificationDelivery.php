<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant\Event;
use App\Models\Tenant\Issue;
use App\Models\Tenant\NotificationIntegration;
use App\Models\Tenant\Project;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

final class NotificationDelivery
{
    public function send(
        NotificationIntegration $integration,
        string $trigger,
        Project $project,
        Event $event,
        ?Issue $issue,
    ): void {
        try {
            Http::timeout(5)
                ->withoutRedirecting()
                ->post($integration->webhook_url, $this->payload($integration->provider, $trigger, $project, $event, $issue))
                ->throw();
        } catch (ConnectionException|RequestException) {
            throw new RuntimeException(sprintf('%s notification delivery failed.', ucfirst($integration->provider)));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(
        string $provider,
        string $trigger,
        Project $project,
        Event $event,
        ?Issue $issue,
    ): array {
        $title = $trigger === 'new_issue'
            ? sprintf('New issue: %s', $issue?->title ?? $event->name)
            : sprintf('Exception event: %s', $event->name);
        $facts = [
            ['title' => 'Project', 'value' => $project->name],
            ['title' => 'Exception', 'value' => $issue?->type ?? 'Exception'],
            ['title' => 'Environment', 'value' => $event->environment ?? 'Unknown'],
            ['title' => 'Occurred', 'value' => $event->occurred_at->toDateTimeString()],
        ];

        return match ($provider) {
            'slack' => [
                'text' => $title,
                'blocks' => [
                    [
                        'type' => 'header',
                        'text' => ['type' => 'plain_text', 'text' => $title],
                    ],
                    [
                        'type' => 'section',
                        'fields' => array_map(
                            static fn (array $fact): array => [
                                'type' => 'mrkdwn',
                                'text' => sprintf('*%s*\n%s', $fact['title'], $fact['value']),
                            ],
                            $facts,
                        ),
                    ],
                ],
            ],
            'teams' => [
                '@type' => 'MessageCard',
                '@context' => 'https://schema.org/extensions',
                'summary' => $title,
                'title' => $title,
                'sections' => [['facts' => $facts]],
            ],
        };
    }
}
