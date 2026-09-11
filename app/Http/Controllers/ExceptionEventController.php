<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\EventType;
use App\Models\Tenant\Event;
use App\Models\Tenant\Project;
use Illuminate\View\View;

class ExceptionEventController extends Controller
{
    public function show(Project $project, Event $exception): View
    {
        abort_unless(
            $exception->project_id === $project->id
                && $exception->type === EventType::Exception->value,
            404,
        );

        return view('tenant.exception.show', [
            'event' => $exception->load([
                'trace.spans' => fn ($query) => $query->orderBy('started_at'),
            ]),
            'project' => $project,
        ]);
    }
}
