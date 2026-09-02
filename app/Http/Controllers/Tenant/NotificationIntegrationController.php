<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\NotificationIntegrationRequest;
use App\Models\Tenant\NotificationIntegration;
use App\Models\Tenant\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationIntegrationController extends Controller
{
    public function overview(): View
    {
        return view('tenant.notifications.overview', [
            'integrations' => NotificationIntegration::query()
                ->with('project')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function index(Project $project): View
    {
        return view('tenant.notifications.index', [
            'project' => $project,
            'integrations' => $project->notificationIntegrations()->orderBy('name')->get(),
        ]);
    }

    public function store(NotificationIntegrationRequest $request, Project $project): RedirectResponse
    {
        $project->notificationIntegrations()->create($this->attributes($request));

        return to_route('projects.notifications.index', $project)
            ->with('status', 'Notification integration added.');
    }

    public function update(NotificationIntegrationRequest $request, Project $project, NotificationIntegration $notification): RedirectResponse
    {
        abort_unless($notification->project_id === $project->id, 404);

        $attributes = $this->attributes($request);

        if (! $request->filled('webhook_url')) {
            unset($attributes['webhook_url']);
        }

        $notification->update($attributes);

        return to_route('projects.notifications.index', $project)
            ->with('status', 'Notification integration updated.');
    }

    public function destroy(Project $project, NotificationIntegration $notification): RedirectResponse
    {
        abort_unless($notification->project_id === $project->id, 404);

        $notification->delete();

        return to_route('projects.notifications.index', $project)
            ->with('status', 'Notification integration disconnected.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(NotificationIntegrationRequest $request): array
    {
        return [
            'provider' => $request->string('provider')->toString(),
            'name' => $request->string('name')->toString(),
            'webhook_url' => $request->string('webhook_url')->toString(),
            'enabled' => $request->boolean('enabled'),
            'notify_on_exception_event' => $request->boolean('notify_on_exception_event'),
            'notify_on_new_issue' => $request->boolean('notify_on_new_issue'),
        ];
    }
}
