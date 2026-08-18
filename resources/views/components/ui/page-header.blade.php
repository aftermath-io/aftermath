@props([
    'title',
    'description' => null,
])

<div class="flex items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold">{{ $title }}</h1>
        @if ($description)
            <p class="mt-1 text-sm text-slate-600">{{ $description }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="shrink-0">
            {{ $actions }}
        </div>
    @endisset
</div>
