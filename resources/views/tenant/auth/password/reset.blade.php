@extends('layouts.main', ['title' => 'Set a new password'])

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-8rem)] max-w-md items-center">
        <x-ui.card class="w-full p-8">
            <form method="POST" action="{{ route('tenant.password.store') }}" class="space-y-6">
                @csrf
                <input name="token" type="hidden" value="{{ $token }}">

                <div>
                    <h1 class="text-2xl font-semibold">Set a new password</h1>
                    <p class="mt-1 text-sm text-slate-600">Choose a strong password for your account.</p>
                </div>

                <x-ui.field label="Email" for="email" error="email">
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required autofocus class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.field label="New password" for="password" error="password">
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.field label="Confirm new password" for="password_confirmation">
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.button type="submit" class="w-full">Reset password</x-ui.button>
            </form>
        </x-ui.card>
    </div>
@endsection
