@props([
    'model',
    'placeholder' => '',
    'disabled' => false,
    'options' => null,
    'value' => null,
])

@php
    $selectClasses = 'js-form-select2 w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg bg-paper focus:border-ink focus:outline-none disabled:opacity-60';
    $current = $value !== null && $value !== '' ? (string) $value : '';
@endphp

<div
    wire:ignore
    class="js-enhanced-select"
    data-wire-model="{{ $model }}"
    data-mode="select2-tags"
    @if ($placeholder !== '') data-placeholder="{{ $placeholder }}" @endif
>
    <select class="{{ $selectClasses }}" @disabled($disabled) {{ $attributes->except(['model', 'placeholder', 'disabled', 'options', 'value']) }}>
        @if ($options !== null)
            @if ($placeholder !== '')
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach (collect($options) as $option)
                @php
                    $optionValue = (string) ($option['value'] ?? $option->value ?? '');
                @endphp
                <option value="{{ $optionValue }}" @selected($current !== '' && $current === $optionValue)>{{ $option['label'] ?? $option->label ?? '' }}</option>
            @endforeach
            @if ($current !== '' && collect($options)->every(fn ($option) => (string) ($option['value'] ?? $option->value ?? '') !== $current))
                <option value="{{ $current }}" selected>{{ $current }}</option>
            @endif
        @else
            {{ $slot }}
        @endif
    </select>
</div>