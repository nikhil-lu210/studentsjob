@props([
    'model',
    'placeholder' => '',
    'disabled' => false,
    'options' => null,
    'value' => null,
    'multiple' => false,
])

@php
    $selectClasses = 'js-form-nice-select w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg bg-paper focus:border-ink focus:outline-none disabled:opacity-60';
    $selected = $multiple
        ? collect($value)->map(fn ($item) => (string) $item)->filter()->values()->all()
        : [];
    $current = ! $multiple && $value !== null && $value !== '' ? (string) $value : '';
@endphp

<div class="js-enhanced-select-field">
    @unless ($multiple)
        <input type="hidden" wire:model="{{ $model }}" value="{{ $current }}" class="js-enhanced-model" data-for="{{ $model }}" />
    @endunless
<div
    wire:ignore
    class="js-enhanced-select"
    data-wire-model="{{ $model }}"
    data-mode="{{ $multiple ? 'nice-select-multiple' : 'nice-select' }}"
    @if ($placeholder !== '') data-placeholder="{{ $placeholder }}" @endif
>
    <select class="{{ $selectClasses }}" @if ($multiple) multiple @endif @disabled($disabled) {{ $attributes->except(['model', 'placeholder', 'disabled', 'options', 'value', 'multiple']) }}>
        @if ($options !== null)
            @if (! $multiple && $placeholder !== '')
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach (collect($options) as $option)
                @php
                    $optionValue = (string) ($option['value'] ?? $option->value ?? '');
                    $isSelected = $multiple
                        ? in_array($optionValue, $selected, true)
                        : ($current !== '' && $current === $optionValue);
                @endphp
                <option value="{{ $optionValue }}" @selected($isSelected)>{{ $option['label'] ?? $option->label ?? '' }}</option>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </select>
</div>
</div>
