@extends('layouts.main', ['title' => $issue->title])

@section('content')
    @php
        $event = $issue->latestEvent;
        $exception = data_get($event?->payload, 'exception.values.0', []);
        $stacktrace = data_get($exception, 'stacktrace.frames', data_get($exception, 'stacktrace', []));
        $frame = collect($stacktrace)->firstWhere('in_app', true) ?? collect($stacktrace)->first();
        $file = data_get($frame, 'file');
        $line = data_get($frame, 'line');
        $environment = $event?->environment;
        $trace = $event?->trace;
    @endphp

    <a href="{{ route('projects.issues.index', $project) }}" class="inline-flex rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
        Back to issues
    </a>
    <div class="mt-2 flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold">{{ $issue->title }}</h1>
            <p class="mt-1 font-mono text-sm text-slate-600">{{ $issue->type }}</p>
        </div>
        <a href="{{ route('projects.issues.events.index', [$project, $issue]) }}" class="shrink-0 rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50">
            {{ $issue->events_count }} {{ Str::plural('event', $issue->events_count) }}
        </a>
    </div>

    <section class="mt-8 overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
        <dl class="grid divide-y divide-slate-200 sm:grid-cols-2 sm:divide-x sm:divide-y-0">
            <div class="px-6 py-5">
                <dt class="text-sm font-medium text-slate-500">File</dt>
                <dd class="mt-1 break-all font-mono text-sm text-slate-950">{{ $file ?? 'Unknown' }}</dd>
            </div>
            <div class="px-6 py-5">
                <dt class="text-sm font-medium text-slate-500">Line</dt>
                <dd class="mt-1 text-sm text-slate-950">{{ $line ?? 'Unknown' }}</dd>
            </div>
            <div class="border-t border-slate-200 px-6 py-5">
                <dt class="text-sm font-medium text-slate-500">First seen</dt>
                <dd class="mt-1 text-sm text-slate-950">{{ $issue->first_seen_at }}</dd>
            </div>
            <div class="border-t border-slate-200 px-6 py-5">
                <dt class="text-sm font-medium text-slate-500">Last seen</dt>
                <dd class="mt-1 text-sm text-slate-950">{{ $issue->last_seen_at }}</dd>
            </div>
            <div class="border-t border-slate-200 px-6 py-5">
                <dt class="text-sm font-medium text-slate-500">Environment</dt>
                <dd class="mt-1 text-sm text-slate-950">{{ $environment }}</dd>
            </div>
            <div class="border-t border-slate-200 px-6 py-5">
                <dt class="text-sm font-medium text-slate-500">Occurrences</dt>
                <dd class="mt-1 text-sm text-slate-950">{{ $issue->events_count }}</dd>
            </div>
        </dl>
    </section>

    <x-stack-trace :stacktrace="$stacktrace" class="mt-8" />

    @if ($trace)
        <x-trace-breadcrumbs :trace="$trace" class="mt-8" />
    @endif
@endsection
