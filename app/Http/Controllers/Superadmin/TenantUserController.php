<?php

declare(strict_types=1);

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTenantUserRequest;
use App\Http\Requests\UpdateTenantUserRequest;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantUserController extends Controller
{
    public function create(Tenant $tenant): View
    {
        return view('superadmin.users.create', compact('tenant'));
    }

    public function store(StoreTenantUserRequest $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validated();

        $tenant->run(function () use ($validated): void {
            User::query()->create($validated);
        });

        return redirect()
            ->route('superadmin.tenants.show', $tenant)
            ->with('status', 'Tenant user created.');
    }

    public function edit(Tenant $tenant, int $user): View
    {
        return view('superadmin.users.edit', [
            'tenant' => $tenant,
            'user' => $this->findUser($tenant, $user),
        ]);
    }

    public function update(UpdateTenantUserRequest $request, Tenant $tenant, int $user): RedirectResponse
    {
        $validated = $request->validated();

        $tenant->run(function () use ($user, $validated): void {
            User::query()->findOrFail($user)->update($validated);
        });

        return redirect()
            ->route('superadmin.tenants.show', $tenant)
            ->with('status', 'Tenant user updated.');
    }

    public function destroy(Tenant $tenant, int $user): RedirectResponse
    {
        $tenant->run(function () use ($user): void {
            User::query()->findOrFail($user)->delete();
        });

        return redirect()
            ->route('superadmin.tenants.show', $tenant)
            ->with('status', 'Tenant user deleted.');
    }

    public function impersonate(Request $request, Tenant $tenant, int $user): RedirectResponse
    {
        $tenantUser = $this->findUser($tenant, $user);
        $token = tenancy()->impersonate($tenant, (string) $tenantUser->getKey(), '/', 'web');
        $domain = $tenant->domains()->value('domain');
        $port = $request->getPort();
        $portSuffix = ($request->isSecure() && $port === 443) || (! $request->isSecure() && $port === 80)
            ? ''
            : ":{$port}";

        return redirect()->away("{$request->getScheme()}://{$domain}{$portSuffix}/impersonate/{$token->token}");
    }

    private function findUser(Tenant $tenant, int $user): User
    {
        return $tenant->run(fn (): User => User::query()->findOrFail($user));
    }
}
