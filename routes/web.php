<?php

use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', function () {
            return view('welcome');
        });

        Route::get('/register', [RegistrationController::class, 'create'])->name('register.create');
        Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');
        Route::view('/docs', 'docs.index')->name('docs.index');
        Route::view('/docs/laravel', 'docs.laravel')->name('docs.laravel');
    });
}
