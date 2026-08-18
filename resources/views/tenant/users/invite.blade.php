@extends('layouts.main', ['title' => 'Invite user'])

@section('content')
    <div class="mx-auto max-w-md">
        <x-ui.card class="p-8">
            <form method="POST" action="{{ route('tenant.users.invite.store') }}" class="space-y-6">
                @csrf

                <div>
                    <h1 class="text-2xl font-semibold">Invite a user</h1>
                    <p class="mt-1 text-sm text-slate-600">They will receive an email to set their password.</p>
                </div>

                <x-ui.field label="Email" for="email" error="email">
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.button type="submit">Send invitation</x-ui.button>
            </form>
        </x-ui.card>
    </div>
@endsection
