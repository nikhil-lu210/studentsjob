@props([
    'tone' => 'default',
    'as' => 'button',
    'href' => null,
])

@php
    $classes = match ($tone) {
        'primary' => 'bg-ink text-paper border-ink hover:opacity-90',
        'danger' => 'border-transparent text-white hover:opacity-90',
        default => 'border-hairline text-ink hover:border-ink hover:bg-subtle',
    };

    $base = 'inline-flex items-center justify-center gap-1 rounded-md border px-2.5 py-1.5 font-mono text-[11px] leading-none transition-colors whitespace-nowrap';
    $dangerStyle = $tone === 'danger' ? 'background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;' : null;
@endphp

@if ($as === 'a' || $href)
    <a href="{{ $href }}" @if ($dangerStyle) style="{{ $dangerStyle }}" @endif {{ $attributes->class([$base, $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="button" @if ($dangerStyle) style="{{ $dangerStyle }}" @endif {{ $attributes->class([$base, $classes]) }}>
        {{ $slot }}
    </button>
@endif
