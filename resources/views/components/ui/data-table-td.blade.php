@props([
    'align' => 'left',
    'muted' => false,
])

@php
    $alignClass = match ($align) {
        'right' => 'text-right',
        'center' => 'text-center',
        default => 'text-left',
    };
@endphp

<td {{ $attributes->class([
    'px-4 py-3 align-middle',
    $alignClass,
    'text-muted' => $muted,
    'text-ink' => ! $muted,
]) }}>
    {{ $slot }}
</td>
