@extends('layouts.superadmin', ['title' => 'Superadmin sign in'])

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-8rem)] max-w-md items-center">
        <x-ui.card class="w-full p-8">
            <form method="POST" action="{{ route('superadmin.login.store') }}" class="space-y-6">
                @csrf

                <div>
                    <h1 class="text-2xl font-semibold">Superadmin sign in</h1>
                    <p class="mt-1 text-sm text-slate-600">Manage tenants and their users.</p>
                </div>

                <x-ui.field label="Email" for="email" error="email">
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.field label="Password" for="password">
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <label class="flex items-center gap-2 text-sm">
                    <input name="remember" type="checkbox" value="1">
                    Remember me
                </label>

                <x-ui.button type="submit" class="w-full">Sign in</x-ui.button>
            </form>
        </x-ui.card>
    </div>
@endsection
