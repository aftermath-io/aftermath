<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Services\ProvisionTenant;
use Illuminate\Http\RedirectResponse;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('registration.create');
    }

    public function store(StoreRegistrationRequest $request, ProvisionTenant $provisionTenant): RedirectResponse
    {
        $validated = $request->validated();

        $provisionTenant->handle(
            domain: $validated['domain'],
            data: ['name' => $validated['tenant_name']],
            userEmail: $validated['email'],
            userPassword: $validated['password'],
            userName: $validated['name'],
        );

        return redirect()->away("{$request->getScheme()}://{$validated['domain']}/login");
    }
}
