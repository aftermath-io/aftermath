@extends('layouts.main', ['title' => "{$project->name} traces"])

@section('content')
    <div>
        <a href="{{ route('projects.show', $project) }}" class="text-sm font-medium text-slate-600 hover:text-slate-950">{{ $project->name }}</a>
        <h1 class="mt-2 text-2xl font-semibold">Traces</h1>
        <p class="mt-2 text-slate-600">Follow each operation from its root span through every recorded service call.</p>
    </div>

    <div class="mt-4 space-y-2">
        @forelse ($traces as $trace)
            @php
                $spans = $trace->spans;
                $traceStartedAt = $trace->started_at->getTimestamp() + ($trace->started_at->micro / 1_000_000);
                $traceFinishedAt = $spans->max(function ($span): float {
                    $finishedAt = $span->finished_at ?? $span->started_at;

                    return $finishedAt->getTimestamp() + ($finishedAt->micro / 1_000_000);
                }) ?? $traceStartedAt;
                $duration = max($traceFinishedAt - $traceStartedAt, 0.001);
                $rootSpan = $spans->first(fn ($span) => ! $span->parent_span_id) ?? $spans->first();
                $hasErrors = $spans->contains(fn ($span) => in_array(strtolower($span->status), ['error', 'failed'], true));
            @endphp
            <details class="group rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
                <summary class="cursor-pointer list-none px-4 py-2 [&::-webkit-details-marker]:hidden">
                    <div class="flex items-start justify-between gap-6">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="truncate font-semibold">{{ $rootSpan?->name ?? 'Empty trace' }}</h2>
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $hasErrors ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $hasErrors ? 'Error' : 'Complete' }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-slate-600">{{ $trace->started_at->format('Y-m-d H:i:s') }} UTC · {{ $spans->count() }} {{ str('span')->plural($spans->count()) }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="font-mono text-sm font-medium">{{ number_format($duration * 1000, 1) }} ms</p>
                            <p class="mt-1 text-xs text-slate-500 group-open:hidden">Expand waterfall</p>
                        </div>
                    </div>
                </summary>

                <div class="border-t border-slate-200 px-4 py-2">
                    @forelse ($spans as $span)
                        @php
                            $spanStart = $span->started_at->getTimestamp() + ($span->started_at->micro / 1_000_000);
                            $spanEnd = $span->finished_at
                                ? $span->finished_at->getTimestamp() + ($span->finished_at->micro / 1_000_000)
                                : $spanStart;
                            $offset = max((($spanStart - $traceStartedAt) / $duration) * 100, 0);
                            $width = max((($spanEnd - $spanStart) / $duration) * 100, 0.75);
                            $spanDuration = max(($spanEnd - $spanStart) * 1000, 0);
                        @endphp
                        <div class="grid grid-cols-[minmax(10rem,1fr)_minmax(12rem,2fr)_4.5rem] items-center gap-4 py-0 text-sm">
                            <div class="min-w-0">
                                <p class="truncate font-medium">{{ $span->name }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $span->kind }} · {{ $span->status }}</p>
                            </div>
                            <div class="h-5 rounded bg-slate-100">
                                <div class="h-5 min-w-0 rounded {{ in_array(strtolower($span->status), ['error', 'failed'], true) ? 'bg-red-500' : 'bg-accent' }}" style="margin-left: {{ min($offset, 99.25) }}%; width: {{ min($width, 100 - min($offset, 99.25)) }}%"></div>
                            </div>
                            <p class="text-right font-mono text-xs text-slate-600">{{ number_format($spanDuration, 1) }} ms</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-600">This trace does not contain any spans.</p>
                    @endforelse
                </div>
            </details>
        @empty
            <div class="rounded-lg bg-white px-6 py-12 text-center shadow-sm ring-1 ring-slate-200">
                <p class="font-medium">No traces received yet.</p>
                <p class="mt-2 text-sm text-slate-600">Send traces to this project’s DSN to inspect their timing here.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $traces->links() }}
    </div>
@endsection
