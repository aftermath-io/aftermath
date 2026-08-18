@extends('layouts.superadmin', ['title' => 'Tenants'])

@section('content')
    <x-ui.page-header title="Tenants" description="Manage tenant workspaces and their users.">
        <x-slot:actions>
            <x-ui.button :href="route('superadmin.tenants.create')">Create tenant</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card class="mt-8 overflow-hidden rounded-xl">
        @if ($tenants->isEmpty())
            <p class="p-6 text-sm text-slate-600">No tenants have been created.</p>
        @else
            <div class="divide-y divide-slate-200">
                @foreach ($tenants as $tenant)
                    <a href="{{ route('superadmin.tenants.show', $tenant) }}" class="flex items-center justify-between gap-4 p-5 hover:bg-slate-50">
                        <div>
                            <p class="font-medium">{{ $tenant->getAttribute('name') }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $tenant->domains->first()?->domain }}</p>
                        </div>
                        <span class="text-sm font-medium text-slate-600">Manage</span>
                    </a>
                @endforeach
            </div>
        @endif
    </x-ui.card>
@endsection
