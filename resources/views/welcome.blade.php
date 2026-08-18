@extends('layouts.landing', ['title' => config('app.name')])

@section('content')
    <main class="relative isolate flex flex-col min-h-screen items-center overflow-hidden bg-gradient-to-br from-indigo-50 via-white to-sky-50 px-6 py-20 sm:px-12 sm:py-28">
        <div class="absolute -top-24 right-0 -z-10 h-72 w-full rounded-full bg-indigo-200/50 blur-3xl"></div>
        <div class="absolute -bottom-32 left-12 -z-10 h-72 w-full rounded-full bg-sky-200/50 blur-3xl"></div>

        <div class="mx-auto text-center">
            <p class="inline-flex rounded-full bg-indigo-100 px-3 py-1 text-sm font-semibold text-indigo-700">Error monitoring for your applications</p>
            <h1 class="mt-5 text-4xl font-semibold tracking-tight text-slate-950 sm:text-6xl">{{ config('app.name') }}</h1>
            <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                Aftermath captures exceptions and logs from your applications, so you can understand errors and act on them quickly.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <x-ui.button :href="route('register.create')" class="px-5 py-3 font-semibold shadow-lg shadow-slate-900/15 transition hover:-translate-y-0.5">
                    Start now
                </x-ui.button>
                <x-ui.button :href="route('docs.index')" variant="secondary" class="px-5 py-3 font-semibold shadow-sm">
                    Read the documentation
                </x-ui.button>
            </div>
        </div>

        <div class="mx-auto mt-16 grid max-w-4xl gap-4 text-left sm:grid-cols-3">
            <x-ui.card class="rounded-xl border border-white/70 bg-white/80 p-5 backdrop-blur">
                <p class="text-sm font-semibold text-slate-900">Capture errors</p>
                <p class="mt-2 text-sm leading-6 text-slate-600">Receive unhandled exceptions as they happen.</p>
            </x-ui.card>
            <x-ui.card class="rounded-xl border border-white/70 bg-white/80 p-5 backdrop-blur">
                <p class="text-sm font-semibold text-slate-900">Keep context</p>
                <p class="mt-2 text-sm leading-6 text-slate-600">Inspect stack traces, logs, and runtime metadata.</p>
            </x-ui.card>
            <x-ui.card class="rounded-xl border border-white/70 bg-white/80 p-5 backdrop-blur">
                <p class="text-sm font-semibold text-slate-900">Resolve faster</p>
                <p class="mt-2 text-sm leading-6 text-slate-600">Focus on the information needed to fix the issue.</p>
            </x-ui.card>
        </div>
    </main>
@endsection
