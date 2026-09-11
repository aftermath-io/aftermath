<?php

declare(strict_types=1);

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExceptionEventController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Tenant\NotificationIntegrationController;
use App\Http\Controllers\Tenant\TenantImpersonationController;
use App\Http\Controllers\Tenant\TenantInvitationController;
use App\Http\Controllers\Tenant\TenantLoginController;
use App\Http\Controllers\Tenant\TenantPasswordController;
use App\Http\Controllers\TraceController;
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
    Route::get('/impersonate/{token}', TenantImpersonationController::class)->name('tenant.impersonate');

    Route::middleware('guest')->group(function () {
        Route::get('/login', [TenantLoginController::class, 'showLoginForm'])->name('tenant.login');
        Route::post('/login', [TenantLoginController::class, 'login'])->name('tenant.login.store');
        Route::get('/forgot-password', [TenantPasswordController::class, 'showForgotPasswordForm'])
            ->name('tenant.password.request');
        Route::post('/forgot-password', [TenantPasswordController::class, 'sendResetLink'])
            ->name('tenant.password.email');
        Route::get('/reset-password/{token}', [TenantPasswordController::class, 'showResetForm'])
            ->name('password.reset');
        Route::post('/reset-password', [TenantPasswordController::class, 'reset'])
            ->name('tenant.password.store');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', DashboardController::class)->name('tenant.home');
        Route::post('/logout', [TenantLoginController::class, 'logout'])->name('tenant.logout');
        Route::get('/password', [TenantPasswordController::class, 'edit'])->name('tenant.password.edit');
        Route::put('/password', [TenantPasswordController::class, 'update'])->name('tenant.password.update');
        Route::get('/notifications', [NotificationIntegrationController::class, 'overview'])
            ->name('tenant.notifications.index');
        Route::get('/users', [TenantInvitationController::class, 'index'])->name('tenant.users.index');
        Route::get('/users/invite', [TenantInvitationController::class, 'create'])->name('tenant.users.invite.create');
        Route::post('/users/invite', [TenantInvitationController::class, 'store'])->name('tenant.users.invite.store');
        Route::resource('projects', ProjectController::class);
        Route::get('projects/{project}/notifications', [NotificationIntegrationController::class, 'index'])
            ->name('projects.notifications.index');
        Route::post('projects/{project}/notifications', [NotificationIntegrationController::class, 'store'])
            ->name('projects.notifications.store');
        Route::put('projects/{project}/notifications/{notification}', [NotificationIntegrationController::class, 'update'])
            ->name('projects.notifications.update');
        Route::delete('projects/{project}/notifications/{notification}', [NotificationIntegrationController::class, 'destroy'])
            ->name('projects.notifications.destroy');
        Route::get('projects/{project}/issues', [IssueController::class, 'index'])
            ->name('projects.issues.index');
        Route::get('projects/{project}/issues/{issue}/events', [IssueController::class, 'events'])
            ->name('projects.issues.events.index');
        Route::get('projects/{project}/issues/{issue}', [IssueController::class, 'show'])
            ->name('projects.issues.show');
        Route::get('projects/{project}/traces', [TraceController::class, 'index'])
            ->name('projects.traces.index');
        Route::get('projects/{project}/exceptions/{exception}', [ExceptionEventController::class, 'show'])
            ->name('projects.exceptions.show');
    });
});
