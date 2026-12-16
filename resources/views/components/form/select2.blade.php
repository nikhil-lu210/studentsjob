@props([
    'model',
    'placeholder' => '',
    'disabled' => false,
    'options' => null,
    'value' => null,
    'live' => false,
])

@php
    $selectClasses = 'js-form-select2 w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg bg-paper focus:border-ink focus:outline-none disabled:opacity-60';
    $current = $value !== null && $value !== '' ? (string) $value : '';
@endphp

<div class="js-enhanced-select-field">
    <input type="hidden" @if ($live) wire:model.live="{{ $model }}" @else wire:model="{{ $model }}" @endif value="{{ $current }}" class="js-enhanced-model" data-for="{{ $model }}" />
<div
    wire:ignore
    class="js-enhanced-select"
    data-wire-model="{{ $model }}"
    data-mode="select2"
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
        @else
            {{ $slot }}
        @endif
    </select>
</div>
</div>