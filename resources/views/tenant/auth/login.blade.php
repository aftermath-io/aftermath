<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tenant Login</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 text-gray-900">
        <main class="mx-auto flex min-h-screen max-w-md items-center px-6">
            <form method="POST" action="{{ route('tenant.login.store') }}" class="w-full space-y-6 rounded-lg bg-white p-8 shadow">
                @csrf

                <div>
                    <h1 class="text-2xl font-semibold">Sign in</h1>
                    <p class="mt-1 text-sm text-gray-600">Access your tenant account.</p>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input name="remember" type="checkbox" value="1">
                    Remember me
                </label>

                <button type="submit" class="w-full rounded-md bg-gray-900 px-4 py-2 font-medium text-white">Sign in</button>
            </form>
        </main>
    </body>
</html>
