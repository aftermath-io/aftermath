<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900">
        @auth
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
                    <a href="{{ route('tenant.home') }}" class="text-lg font-semibold">{{ config('app.name') }}</a>

                    <nav class="flex items-center gap-5 text-sm font-medium">
                        <a href="{{ route('tenant.home') }}" class="text-slate-600 hover:text-slate-950">Dashboard</a>
                        <a href="{{ route('projects.index') }}" class="text-slate-600 hover:text-slate-950">Projects</a>
                        <a href="{{ route('docs.index') }}" class="text-slate-600 hover:text-slate-950">Documentation</a>
                        <form method="POST" action="{{ route('tenant.logout') }}">
                            @csrf
                            <button type="submit" class="text-slate-600 hover:text-slate-950">Sign out</button>
                        </form>
                    </nav>
                </div>
            </header>
        @endauth

        <main class="mx-auto max-w-6xl px-6 py-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </main>
    </body>
</html>