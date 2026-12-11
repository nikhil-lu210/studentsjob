@props([
    'align' => 'left',
    'width' => null,
])

@php
    $alignClass = match ($align) {
        'right' => 'text-right',
        'center' => 'text-center',
        default => 'text-left',
    };
@endphp

<th
    {{ $attributes->class(['px-4 py-3 font-medium whitespace-nowrap', $alignClass]) }}
    @if ($width) style="width: {{ $width }}" @endif
>
    {{ $slot }}
</th>
