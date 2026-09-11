@props([
    'stacktrace' => [],
])

@php
    $firstStackFrame = is_array($stacktrace) ? ($stacktrace[0] ?? null) : $stacktrace;
@endphp

<section {{ $attributes }}>
    <details class="group">
        <summary class="cursor-pointer list-none [&::-webkit-details-marker]:hidden">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-lg font-semibold">Stack trace</h2>
                <span class="text-sm font-medium text-slate-600 group-open:hidden">Expand</span>
                <span class="hidden text-sm font-medium text-slate-600 group-open:inline">Collapse</span>
            </div>
            @if ($firstStackFrame)
                <div class="mt-4 overflow-hidden rounded-lg bg-slate-950 shadow-sm group-open:hidden">
                    <ol class="divide-y divide-slate-800">
                        <li class="grid gap-2 px-5 py-4 text-sm md:grid-cols-[3rem_1fr]">
                            <span class="font-mono text-slate-500">#0</span>
                            <div class="min-w-0">
                                @if (is_array($firstStackFrame))
                                    <p class="break-all font-mono text-slate-100">{{ data_get($firstStackFrame, 'module') }}{{ data_get($firstStackFrame, 'function') ? '::'.data_get($firstStackFrame, 'function') : '' }}</p>
                                    @if (data_get($firstStackFrame, 'file'))
                                        <p class="mt-1 break-all font-mono text-xs text-slate-400">{{ data_get($firstStackFrame, 'file') }}@if(data_get($firstStackFrame, 'line')):{{ data_get($firstStackFrame, 'line') }}@endif</p>
                                    @endif
                                @else
                                    <p class="whitespace-pre-wrap break-all font-mono text-slate-100">{{ Str::before($firstStackFrame, "\n") }}</p>
                                @endif
                            </div>
                        </li>
                    </ol>
                </div>
            @endif
        </summary>

        <div class="mt-4 overflow-hidden rounded-lg bg-slate-950 shadow-sm">
            @if (is_array($stacktrace))
                <ol class="divide-y divide-slate-800">
                    @forelse ($stacktrace as $index => $stackFrame)
                        <li class="grid gap-2 px-5 py-4 text-sm md:grid-cols-[3rem_1fr]">
                            <span class="font-mono text-slate-500">#{{ $index }}</span>
                            <div class="min-w-0">
                                @if (is_array($stackFrame))
                                    <p class="break-all font-mono text-slate-100">{{ data_get($stackFrame, 'module') }}{{ data_get($stackFrame, 'function') ? '::'.data_get($stackFrame, 'function') : '' }}</p>
                                    @if (data_get($stackFrame, 'file'))
                                        <p class="mt-1 break-all font-mono text-xs text-slate-400">{{ data_get($stackFrame, 'file') }}@if(data_get($stackFrame, 'line')):{{ data_get($stackFrame, 'line') }}@endif</p>
                                    @endif
                                @else
                                    <p class="whitespace-pre-wrap break-all font-mono text-slate-100">{{ $stackFrame }}</p>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="px-5 py-4 text-sm text-slate-400">No stack trace was provided.</li>
                    @endforelse
                </ol>
            @elseif ($stacktrace)
                <pre class="overflow-x-auto p-5 text-sm leading-6 text-slate-100"><code>{{ $stacktrace }}</code></pre>
            @else
                <p class="px-5 py-4 text-sm text-slate-400">No stack trace was provided.</p>
            @endif
        </div>
    </details>
</section>
