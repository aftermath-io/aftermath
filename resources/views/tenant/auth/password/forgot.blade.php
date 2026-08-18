@extends('layouts.main', ['title' => 'Reset password'])

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-8rem)] max-w-md items-center">
        <x-ui.card class="w-full p-8">
            <form method="POST" action="{{ route('tenant.password.email') }}" class="space-y-6">
                @csrf

                <div>
                    <h1 class="text-2xl font-semibold">Reset password</h1>
                    <p class="mt-1 text-sm text-slate-600">Enter your email and we will send a reset link.</p>
                </div>

                <x-ui.field label="Email" for="email" error="email">
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                </x-ui.field>

                <x-ui.button type="submit" class="w-full">Email password reset link</x-ui.button>
            </form>
        </x-ui.card>
    </div>
@endsection
