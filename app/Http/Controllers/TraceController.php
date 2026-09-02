<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Tenant\Project;
use Illuminate\View\View;

class TraceController extends Controller
{
    public function index(Project $project): View
    {
        return view('tenant.trace.index', [
            'project' => $project,
            'traces' => $project->traces()
                ->with(['spans' => fn ($query) => $query->orderBy('started_at')])
                ->latest('started_at')
                ->paginate(20),
        ]);
    }
}
