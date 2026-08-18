@extends('layouts.main', ['title' => 'Users'])

@section('content')
    <x-ui.page-header title="Users" description="Manage the people with access to this tenant.">
        <x-slot:actions>
            <x-ui.button :href="route('tenant.users.invite.create')">Invite user</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card class="mt-8 overflow-hidden">
        @forelse ($users as $user)
            <div class="border-b border-slate-200 px-6 py-4 last:border-0">
                <h2 class="font-medium">{{ $user->name }}</h2>
                <p class="mt-1 text-sm text-slate-600">{{ $user->email }}</p>
            </div>
        @empty
            <div class="px-6 py-12 text-center">
                <p class="font-medium">No users yet.</p>
                <p class="mt-1 text-sm text-slate-600">Invite a user to give them access to this tenant.</p>
            </div>
        @endforelse
    </x-ui.card>

    @if ($users->hasPages())
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    @endif
@endsection
