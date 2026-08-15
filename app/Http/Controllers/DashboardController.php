<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        $tenantName = tenant('name') ?? data_get(tenant('data'), 'name') ?? tenant('id');

        return "This is your multi-tenant application. This route is coming from tenant: {$tenantName}";
    }
}
