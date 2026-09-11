@extends('layouts.main', ['title' => $event->name])

@section('content')
    @php
        $exception = data_get($event->payload, 'exception.values.0', []);
        $stacktrace = data_get($exception, 'stacktrace.frames', data_get($exception, 'stacktrace', []));
        $frame = collect($stacktrace)->firstWhere('in_app', true) ?? collect($stacktrace)->first();
        $file = data_get($frame, 'file');
        $line = data_get($frame, 'line');
        $type = data_get($exception, 'type');
        $mechanism = data_get($exception, 'mechanism.type');
        $handled = data_get($exception, 'handled');
        $message = data_get($exception, 'message', $event->name);
        $metadata = data_get($event->payload, 'metadata', []);
        $trace = $event->trace;
    @endphp

    <a href="{{ route('projects.show', $project) }}" class="inline-flex rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
        Back to {{ $project->name }}
    </a>
    <h1 class="mt-2 text-2xl font-semibold">{{ $message }}</h1>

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
                <dt class="text-sm font-medium text-slate-500">Exception</dt>
                <dd class="mt-1 break-all font-mono text-sm text-slate-950">{{ $type ?? 'Unknown' }}</dd>
            </div>
            <div class="border-t border-slate-200 px-6 py-5">
                <dt class="text-sm font-medium text-slate-500">Handled</dt>
                <dd class="mt-1 text-sm text-slate-950">{{ is_null($handled) ? 'Unknown' : ($handled ? 'Yes' : 'No') }}</dd>
            </div>
            <div class="border-t border-slate-200 px-6 py-5">
                <dt class="text-sm font-medium text-slate-500">Occurred</dt>
                <dd class="mt-1 text-sm text-slate-950">{{ $event->occurred_at }}</dd>
            </div>
            <div class="border-t border-slate-200 px-6 py-5">
                <dt class="text-sm font-medium text-slate-500">Environment</dt>
                @if ($event->environment)
                    <dd class="mt-1 text-sm text-slate-950">{{ $event->environment }}</dd>
                @else
                    <dd class="mt-1 text-sm text-slate-950">Unknown</dd>
                @endif
            </div>
        </dl>
    </section>

    <x-stack-trace :stacktrace="$stacktrace" class="mt-8" />

    @if ($trace)
        <x-trace-breadcrumbs :trace="$trace" class="mt-8" />
    @endif

    @if ($mechanism || $metadata)
        <section class="mt-8">
            <h2 class="text-lg font-semibold">Metadata</h2>
            <pre class="mt-4 overflow-x-auto rounded-lg bg-slate-950 p-5 text-sm leading-6 text-slate-100 shadow-sm"><code>{{ json_encode(array_filter(['mechanism' => $mechanism, 'metadata' => $metadata]), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
        </section>
    @endif
@endsection
