@extends('layouts.superadmin', ['title' => $tenant->getAttribute('name')])

@section('content')
    <x-ui.page-header :title="$tenant->getAttribute('name')" :description="$domain">
        <x-slot:actions>
            <x-ui.button :href="route('superadmin.tenants.edit', $tenant)" variant="secondary">Edit tenant</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <section class="mt-10">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold">Tenant users</h2>
                <p class="mt-1 text-sm text-slate-600">Passwords can only be set when creating a user.</p>
            </div>
            <x-ui.button :href="route('superadmin.tenants.users.create', $tenant)">Create user</x-ui.button>
        </div>

        <x-ui.card class="mt-4 overflow-hidden rounded-xl">
            @if ($users->isEmpty())
                <p class="p-6 text-sm text-slate-600">This tenant has no users.</p>
            @else
                <div class="divide-y divide-slate-200">
                    @foreach ($users as $user)
                        <div class="flex items-center justify-between gap-4 p-5">
                            <div>
                                <p class="font-medium">{{ $user->name }}</p>
                                <p class="mt-1 text-sm text-slate-600">{{ $user->email }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <form method="POST" action="{{ route('superadmin.tenants.users.impersonate', [$tenant, $user]) }}" target="_blank">
                                    @csrf
                                    <x-ui.button type="submit" variant="secondary">Sign in as user</x-ui.button>
                                </form>
                                <a href="{{ route('superadmin.tenants.users.edit', [$tenant, $user]) }}" class="text-sm font-medium text-slate-700 hover:text-slate-950">Edit</a>
                                <form method="POST" action="{{ route('superadmin.tenants.users.destroy', [$tenant, $user]) }}" onsubmit="return confirm('Delete this tenant user?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button type="submit" variant="danger">Delete</x-ui.button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-ui.card>
    </section>

    <section class="mt-10 border-t border-slate-200 pt-8">
        <h2 class="text-lg font-semibold text-red-800">Delete tenant</h2>
        <p class="mt-1 text-sm text-slate-600">This also removes its dedicated database and all tenant data.</p>
        <form method="POST" action="{{ route('superadmin.tenants.destroy', $tenant) }}" class="mt-4" onsubmit="return confirm('Delete this tenant and all of its data?')">
            @csrf
            @method('DELETE')
            <x-ui.button type="submit" variant="danger">Delete tenant</x-ui.button>
        </form>
    </section>
@endsection
