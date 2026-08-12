<?php

declare(strict_types=1);

use App\Http\Controllers\Tenant\TenantLoginController;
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
    Route::middleware('guest')->group(function () {
        Route::get('/login', [TenantLoginController::class, 'showLoginForm'])->name('tenant.login');
        Route::post('/login', [TenantLoginController::class, 'login'])->name('tenant.login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', function () {
            $tenantName = tenant('name') ?? data_get(tenant('data'), 'name') ?? tenant('id');

            return "This is your multi-tenant application. This route is coming from tenant: {$tenantName}";
        })->name('tenant.home');
        Route::post('/logout', [TenantLoginController::class, 'logout'])->name('tenant.logout');
    });
});
