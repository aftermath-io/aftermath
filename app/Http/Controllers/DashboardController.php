<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Tenant\Event;
use App\Models\Tenant\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $tenantName = tenant('name') ?? data_get(tenant('data'), 'name') ?? tenant('id');

        return view('tenant.dashboard', [
            'tenantName' => $tenantName,
            'projectCount' => Project::query()->count(),
            'eventCount' => Event::query()->count(),
        ]);
    }
}
