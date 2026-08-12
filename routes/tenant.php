<?php

declare(strict_types=1);

use App\Http\Controllers\TenantAuthenticatedSessionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    Route::get('/', function () {
        return Auth::check()
            ? redirect()->route('tenant.dashboard', absolute: false)
            : redirect()->route('tenant.login', absolute: false);
    })->name('tenant.home');

    Route::get('/login', [TenantAuthenticatedSessionController::class, 'create'])->name('tenant.login');
    Route::post('/login', [TenantAuthenticatedSessionController::class, 'store'])->name('tenant.login.store');
    Route::post('/logout', [TenantAuthenticatedSessionController::class, 'destroy'])->name('tenant.logout');

    Route::get('/dashboard', function () {
        if (! Auth::check()) {
            return redirect()->route('tenant.login', absolute: false);
        }

        $tenantName = tenant('name') ?? data_get(tenant('data'), 'name') ?? tenant('id');

        return "This is your multi-tenant application. This route is coming from tenant: {$tenantName}";
    })->name('tenant.dashboard');
});
