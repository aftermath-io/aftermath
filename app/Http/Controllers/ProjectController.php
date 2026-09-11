<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\EventType;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Tenant\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('tenant.project.index', [
            'projects' => Project::query()->latest()->paginate(),
        ]);
    }

    public function create(): View
    {
        return view('tenant.project.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $project = new Project($request->validated());
        $project->id = (string) Str::uuid();
        $project->dsn = sprintf('%s:%s', tenant('id'), $project->id);
        $project->save();

        return to_route('projects.show', $project)
            ->with('status', 'Project created.');
    }

    public function show(Project $project): View
    {
        return view('tenant.project.show', [
            'project' => $project,
            'hasEvents' => $project->events()->exists(),
            'issues' => $project->issues()
                ->with('latestEvent')
                ->latest('last_seen_at')
                ->limit(10)
                ->get(),
            'logEvents' => $project->events()
                ->where('type', EventType::Log->value)
                ->latest('occurred_at')
                ->get(),
        ]);
    }

    public function edit(Project $project): View
    {
        return view('tenant.project.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return to_route('projects.show', $project)
            ->with('status', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return to_route('projects.index')
            ->with('status', 'Project deleted.');
    }
}
