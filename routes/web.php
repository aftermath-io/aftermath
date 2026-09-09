<?php

use App\Http\Controllers\LegalContactController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Superadmin\AuthenticatedSessionController;
use App\Http\Controllers\Superadmin\TenantController;
use App\Http\Controllers\Superadmin\TenantUserController;
use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', function () {
            return view('welcome');
        });

        Route::view('/impressum', 'legal.imprint')->name('imprint');
        Route::post('/impressum/kontakt', [LegalContactController::class, 'store'])
            ->middleware('throttle:3,1')
            ->name('legal-contact.store');
        Route::view('/datenschutz', 'legal.privacy')->name('privacy');

        // Route::get('/register', [RegistrationController::class, 'create'])->name('register.create');
        // Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');
        Route::view('/docs', 'docs.index')->name('docs.index');
        Route::view('/docs/laravel', 'docs.laravel')->name('docs.laravel');
        Route::view('/docs/slack-notifications', 'docs.slack')->name('docs.slack');
        Route::view('/docs/teams-notifications', 'docs.teams')->name('docs.teams');

        Route::middleware('guest')->group(function () {
            Route::get('/superadmin/login', [AuthenticatedSessionController::class, 'create'])->name('superadmin.login');
            Route::post('/superadmin/login', [AuthenticatedSessionController::class, 'store'])->name('superadmin.login.store');
        });

        Route::middleware('auth')->prefix('superadmin')->name('superadmin.')->group(function () {
            Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
            Route::resource('tenants', TenantController::class);
            Route::get('tenants/{tenant}/users/create', [TenantUserController::class, 'create'])->name('tenants.users.create');
            Route::post('tenants/{tenant}/users', [TenantUserController::class, 'store'])->name('tenants.users.store');
            Route::get('tenants/{tenant}/users/{user}/edit', [TenantUserController::class, 'edit'])->name('tenants.users.edit');
            Route::put('tenants/{tenant}/users/{user}', [TenantUserController::class, 'update'])->name('tenants.users.update');
            Route::delete('tenants/{tenant}/users/{user}', [TenantUserController::class, 'destroy'])->name('tenants.users.destroy');
            Route::post('tenants/{tenant}/users/{user}/impersonate', [TenantUserController::class, 'impersonate'])->name('tenants.users.impersonate');
        });
    });
}
