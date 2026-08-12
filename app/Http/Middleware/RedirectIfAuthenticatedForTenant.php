<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\RedirectIfAuthenticated as Middleware;
use Illuminate\Http\Request;

class RedirectIfAuthenticatedForTenant extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        return route('tenant.dashboard', absolute: false);
    }
}
