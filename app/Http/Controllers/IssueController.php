<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Tenant\Issue;
use App\Models\Tenant\Project;
use Illuminate\View\View;

class IssueController extends Controller
{
    public function index(Project $project): View
    {
        return view('tenant.issue.index', [
            'project' => $project,
            'issues' => $project->issues()
                ->latest('last_seen_at')
                ->paginate(20),
        ]);
    }

    public function show(Project $project, Issue $issue): View
    {
        abort_unless($issue->project_id === $project->id, 404);

        return view('tenant.issue.show', [
            'project' => $project,
            'issue' => $issue->load([
                'latestEvent.trace.spans' => fn ($query) => $query->orderBy('started_at'),
            ]),
        ]);
    }

    public function events(Project $project, Issue $issue): View
    {
        abort_unless($issue->project_id === $project->id, 404);

        return view('tenant.issue.events', [
            'project' => $project,
            'issue' => $issue,
            'events' => $issue->events()
                ->latest('occurred_at')
                ->paginate(20),
        ]);
    }
}
