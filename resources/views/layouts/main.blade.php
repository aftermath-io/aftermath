<x-layouts.base :title="$title ?? null">
    @auth
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
                <a href="{{ route('tenant.home') }}" class="text-lg font-semibold">
                    <img src="{{ global_asset('assets/appname.png') }}" alt="{{ config('app.name') }} logo" class="h-8 w-auto">
                </a>

                <nav class="flex items-center gap-5 text-sm font-medium">
                    <a href="{{ route('tenant.home') }}" class="text-slate-600 hover:text-slate-950">Dashboard</a>
                    <a href="{{ route('projects.index') }}" class="text-slate-600 hover:text-slate-950">Projects</a>
                    <a href="{{ route('tenant.notifications.index') }}" class="text-slate-600 hover:text-slate-950">Notifications</a>
                    <a href="{{ route('tenant.users.index') }}" class="text-slate-600 hover:text-slate-950">Users</a>
                    <a href="{{ route('tenant.password.edit') }}" class="text-slate-600 hover:text-slate-950">Account</a>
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
        <x-ui.status-message />

        @yield('content')
    </main>
</x-layouts.base>
