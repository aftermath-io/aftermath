@extends('layouts.main', ['title' => 'Change password'])

@section('content')
    <div class="mx-auto max-w-md">
        <x-ui.card class="p-8">
            <form method="POST" action="{{ route('tenant.password.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <h1 class="text-2xl font-semibold">Change password</h1>
                    <p class="mt-1 text-sm text-slate-600">Choose a strong password for your account.</p>
                </div>

                <x-ui.field label="Current password" for="current_password" error="current_password">
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.field label="New password" for="password" error="password">
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.field label="Confirm new password" for="password_confirmation">
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.button type="submit">Update password</x-ui.button>
            </form>
        </x-ui.card>
    </div>
@endsection
