@props([
    'href' => null,
    'variant' => 'primary',
])

@php
    $classes = match ($variant) {
        'secondary' => 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50',
        'danger' => 'text-red-700 hover:text-red-900',
        default => 'bg-slate-900 text-white hover:bg-slate-700',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class("inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium {$classes}") }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->class("inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium {$classes}") }}>
        {{ $slot }}
    </button>
@endif
