@props([
    'model',
    'options' => [],
    'value' => '',
])

<div {{ $attributes->class('flex flex-wrap gap-2') }} role="radiogroup">
    @foreach (collect($options) as $option)
        @php
            $optionValue = (string) ($option['value'] ?? '');
            $selected = (string) $value === $optionValue;
        @endphp
        <button
            type="button"
            wire:click="$set('{{ $model }}', '{{ $optionValue }}')"
            aria-pressed="{{ $selected ? 'true' : 'false' }}"
            @class([
                'rounded-lg border px-3.5 py-2 text-sm transition-colors',
                'border-ink bg-ink text-paper' => $selected,
                'border-hairline bg-paper text-ink hover:border-ink' => ! $selected,
            ])
        >{{ $option['label'] ?? '' }}</button>
    @endforeach
</div>
