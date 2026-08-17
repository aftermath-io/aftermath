@extends('layouts.main', ['title' => 'Documentation | '.config('app.name')])

@section('content')
    <div class="mx-auto max-w-3xl py-12">
        <a href="/" class="text-sm font-medium text-slate-600 hover:text-slate-950">← {{ config('app.name') }}</a>

        <div class="mt-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Documentation</p>
            <h1 class="mt-2 text-4xl font-semibold tracking-tight">Get started with Aftermath</h1>
            <p class="mt-4 text-lg leading-8 text-slate-600">
                Capture and investigate application errors with integrations tailored to your stack.
            </p>
        </div>

        <section class="mt-12">
            <h2 class="text-2xl font-semibold">Integrations</h2>
            <div class="mt-4">
                <a href="{{ route('docs.laravel') }}" class="block rounded-lg border border-slate-200 bg-white p-6 shadow-sm transition hover:border-indigo-300 hover:shadow">
                    <h3 class="text-lg font-semibold">Laravel</h3>
                    <p class="mt-2 text-slate-600">Install the Aftermath Laravel package and report exceptions and logs.</p>
                    <span class="mt-4 inline-block text-sm font-semibold text-indigo-600">View Laravel integration →</span>
                </a>
            </div>
        </section>
    </div>
@endsection
