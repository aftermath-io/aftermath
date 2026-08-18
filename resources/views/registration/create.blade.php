@extends('layouts.main', ['title' => 'Start with '.config('app.name')])

@section('content')
    <div class="mx-auto max-w-xl py-12">
        <a href="/" class="text-sm font-medium text-slate-600 hover:text-slate-950">← {{ config('app.name') }}</a>

        <div class="mt-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Get started</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight">Create your workspace</h1>
            <p class="mt-3 text-slate-600">We will set up your workspace, database, and first user right away.</p>
        </div>

        <x-ui.card class="mt-8 rounded-xl p-6">
        <form method="POST" action="{{ route('register.store') }}" class="space-y-6">
            @csrf

            <x-ui.field label="Workspace name" for="tenant_name" error="tenant_name">
                <input id="tenant_name" name="tenant_name" type="text" value="{{ old('tenant_name') }}" required autofocus class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </x-ui.field>

            <x-ui.field label="Workspace address" for="subdomain" error="subdomain">
                <div class="mt-2 flex rounded-md shadow-sm">
                    <input id="subdomain" name="subdomain" type="text" value="{{ old('subdomain') }}" required class="block min-w-0 flex-1 rounded-l-md border-slate-300 focus:border-indigo-500 focus:ring-indigo-500" aria-describedby="subdomain-suffix">
                    <span id="subdomain-suffix" class="inline-flex items-center rounded-r-md border border-l-0 border-slate-300 bg-slate-50 px-3 text-sm text-slate-500">.{{ request()->getHttpHost() }}</span>
                </div>
                @error('domain')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </x-ui.field>

            <div class="border-t border-slate-200 pt-6">
                <h2 class="text-lg font-semibold">Your account</h2>

                <div class="mt-4 space-y-4">
                    <x-ui.field label="Name" for="name" error="name">
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </x-ui.field>

                    <x-ui.field label="Email address" for="email" error="email">
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </x-ui.field>

                    <x-ui.field label="Password" for="password" error="password">
                        <input id="password" name="password" type="password" required autocomplete="new-password" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </x-ui.field>

                    <x-ui.field label="Confirm password" for="password_confirmation">
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </x-ui.field>
                </div>
            </div>

            <x-ui.button type="submit" class="w-full py-3 font-semibold">Create workspace</x-ui.button>
        </form>
        </x-ui.card>
    </div>
@endsection
