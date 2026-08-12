<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tenant Login</title>
    </head>
    <body>
        <main>
            <h1>Tenant Login</h1>

            @if ($errors->any())
                <div>
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('tenant.login.store', absolute: false) }}">
                @csrf

                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required>
                </div>

                <div>
                    <label for="remember">
                        <input id="remember" name="remember" type="checkbox" value="1">
                        Remember me
                    </label>
                </div>

                <button type="submit">Login</button>
            </form>
        </main>
    </body>
</html>
