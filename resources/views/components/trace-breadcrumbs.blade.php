@props([
    'trace',
])

<section {{ $attributes }}>
    <h2 class="text-lg font-semibold">Breadcrumbs</h2>
    <div class="mt-4 overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-slate-200">
        <ol class="ml-5 border-l border-slate-200">
            @forelse ($trace->spans as $span)
                @php
                    $isException = in_array(strtolower($span->status), ['error', 'failed'], true)
                        || in_array(strtolower($span->kind), ['exception', 'error', 'failed'], true);
                    $spanEnd = $span->finished_at ?? $span->started_at;
                    $duration = max(
                        (($spanEnd->getTimestamp() + $spanEnd->micro / 1_000_000)
                            - ($span->started_at->getTimestamp() + $span->started_at->micro / 1_000_000)) * 1000,
                        0,
                    );
                @endphp
                <li class="relative px-4 py-3">
                    <span class="absolute -left-1.5 top-4 size-3 rounded-full border {{ $isException ? 'border-red-300 bg-red-100' : 'border-violet-300 bg-violet-100' }}"></span>
                    <div class="flex items-start justify-between gap-3">
                        <p class="min-w-0 break-words text-sm font-medium {{ $isException ? 'text-red-700' : 'text-violet-700' }}">{{ $span->name }}</p>
                        <div class="shrink-0 text-right text-xs">
                            <p class="{{ $isException ? 'text-red-700' : 'text-slate-600' }}">{{ $span->status }}</p>
                            <p class="mt-1 text-slate-500">{{ number_format($duration, 1) }} ms</p>
                        </div>
                    </div>
                    <p class="mt-1 font-mono text-xs text-slate-700">{{ $span->kind }}</p>
                    @if ($span->parent_span_id)
                        <p class="mt-2 break-all font-mono text-xs text-slate-500">Parent: {{ $span->parent_span_id }}</p>
                    @endif
                    @if ($span->attributes)
                        <pre class="mt-3 overflow-x-auto rounded border border-slate-200 bg-slate-50 p-3 text-xs leading-5 text-slate-700"><code>{{ json_encode($span->attributes, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                    @endif
                </li>
            @empty
                <li class="px-4 py-3 text-sm text-slate-600">This trace does not contain any spans.</li>
            @endforelse
        </ol>
    </div>
</section>
