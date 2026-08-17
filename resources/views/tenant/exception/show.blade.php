@extends('layouts.main', ['title' => $event->name])

@section('content')
    @php
        $exception = data_get($event->payload, 'exception.values.0', []);
        $trace = data_get($exception, 'stacktrace', []);
        $frame = collect($trace)->firstWhere('in_app', true) ?? collect($trace)->first();
        $file = data_get($frame, 'file');
        $line = data_get($frame, 'line');
        $type = data_get($exception, 'type');
        $mechanism = data_get($exception, 'mechanism.type');
        $handled = data_get($exception, 'handled');
        $message = data_get($exception, 'message', $event->name);
        $metadata = data_get($event->payload, 'metadata', []);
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

    <section class="mt-8">
        <h2 class="text-lg font-semibold">Stack trace</h2>

        <div class="mt-4 overflow-hidden rounded-lg bg-slate-950 shadow-sm">
            @if (is_array($trace))
                <ol class="divide-y divide-slate-800">
                    @forelse ($trace as $index => $frame)
                        <li class="grid gap-2 px-5 py-4 text-sm md:grid-cols-[3rem_1fr]">
                            <span class="font-mono text-slate-500">#{{ $index }}</span>
                            <div class="min-w-0">
                                @if (is_array($frame))
                                    <p class="break-all font-mono text-slate-100">{{ data_get($frame, 'module') }}{{ data_get($frame, 'function') ? '::'.data_get($frame, 'function') : '' }}</p>
                                    @if (data_get($frame, 'file'))
                                        <p class="mt-1 break-all font-mono text-xs text-slate-400">{{ data_get($frame, 'file') }}@if(data_get($frame, 'line')):{{ data_get($frame, 'line') }}@endif</p>
                                    @endif
                                @else
                                    <p class="whitespace-pre-wrap break-all font-mono text-slate-100">{{ $frame }}</p>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="px-5 py-4 text-sm text-slate-400">No stack trace was provided.</li>
                    @endforelse
                </ol>
            @elseif ($trace)
                <pre class="overflow-x-auto p-5 text-sm leading-6 text-slate-100"><code>{{ $trace }}</code></pre>
            @else
                <p class="px-5 py-4 text-sm text-slate-400">No stack trace was provided.</p>
            @endif
        </div>
    </section>

    @if ($mechanism || $metadata)
        <section class="mt-8">
            <h2 class="text-lg font-semibold">Metadata</h2>
            <pre class="mt-4 overflow-x-auto rounded-lg bg-slate-950 p-5 text-sm leading-6 text-slate-100 shadow-sm"><code>{{ json_encode(array_filter(['mechanism' => $mechanism, 'metadata' => $metadata]), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
        </section>
    @endif
@endsection
