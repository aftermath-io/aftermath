@props([
    'label',
    'for',
    'error' => null,
])

<div>
    <label for="{{ $for }}" class="block text-sm font-medium">{{ $label }}</label>
    {{ $slot }}
    @if ($error && $errors->has($error))
        <p class="mt-1 text-sm text-red-600">{{ $errors->first($error) }}</p>
    @endif
</div>
