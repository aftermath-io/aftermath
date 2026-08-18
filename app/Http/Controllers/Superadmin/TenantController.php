<?php

declare(strict_types=1);

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTenantRequest;
use App\Http\Requests\UpdateTenantRequest;
use App\Models\Tenant;
use App\Models\User;
use App\Services\ProvisionTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        return view('superadmin.tenants.index', [
            'tenants' => Tenant::query()->with('domains')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('superadmin.tenants.create');
    }

    public function store(StoreTenantRequest $request, ProvisionTenant $provisionTenant): RedirectResponse
    {
        $validated = $request->validated();

        $tenant = $provisionTenant->handle(
            domain: $validated['domain'],
            data: ['name' => $validated['tenant_name']],
            userEmail: $validated['user_email'],
            userPassword: $validated['password'],
            userName: $validated['user_name'],
        );

        return redirect()
            ->route('superadmin.tenants.show', $tenant)
            ->with('status', 'Tenant created.');
    }

    public function show(Tenant $tenant): View
    {
        return view('superadmin.tenants.show', [
            'tenant' => $tenant,
            'domain' => $tenant->domains()->value('domain'),
            'users' => $tenant->run(
                fn () => User::query()->orderBy('name')->get(['id', 'name', 'email', 'created_at']),
            ),
        ]);
    }

    public function edit(Tenant $tenant): View
    {
        return view('superadmin.tenants.edit', [
            'tenant' => $tenant,
            'domain' => $tenant->domains()->value('domain'),
        ]);
    }

    public function update(UpdateTenantRequest $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validated();

        $tenant->update(['name' => $validated['tenant_name']]);
        $tenant->domains()->firstOrFail()->update(['domain' => $validated['domain']]);

        return redirect()
            ->route('superadmin.tenants.show', $tenant)
            ->with('status', 'Tenant updated.');
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        $tenant->delete();

        return redirect()
            ->route('superadmin.tenants.index')
            ->with('status', 'Tenant deleted.');
    }
}
