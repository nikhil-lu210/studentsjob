@props([
    'type' => 'button',
    'variant' => 'primary',
])

@php
    $variants = [
        'primary' => 'border-transparent bg-ink text-paper hover:opacity-90',
        'secondary' => 'border-hairline bg-paper text-ink hover:border-ink',
        'danger' => 'border-transparent bg-red-700 text-white hover:bg-red-800',
    ];

    $inline = match ($variant) {
        'danger' => 'background-color: #b91c1c; color: #ffffff;',
        'secondary' => null,
        default => 'background-color: #0a0a0a; color: #ffffff;',
    };
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->class([
        'inline-flex items-center justify-center rounded-lg border px-4 py-2.5 font-mono text-xs font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50',
        $variants[$variant] ?? $variants['primary'],
    ]) }}
    @if ($inline) style="{{ $inline }}" @endif
>
    {{ $slot }}
</button>
