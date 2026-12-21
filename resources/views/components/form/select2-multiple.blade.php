@props([
    'model',
    'placeholder' => '',
    'disabled' => false,
    'options' => [],
    'value' => [],
    'tags' => false,
])

@php
    $selectClasses = 'js-form-select2 w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg bg-paper focus:border-ink focus:outline-none disabled:opacity-60';
    $selected = collect($value)->map(fn ($item) => (string) $item)->filter()->values()->all();
    $optionValues = collect($options)->map(fn ($option) => (string) ($option['value'] ?? $option->value ?? ''))->all();
@endphp

<div
    wire:ignore
    class="js-enhanced-select"
    data-wire-model="{{ $model }}"
    data-mode="{{ $tags ? 'select2-tags-multiple' : 'select2-multiple' }}"
    @if ($placeholder !== '') data-placeholder="{{ $placeholder }}" @endif
>
    <select class="{{ $selectClasses }}" multiple @disabled($disabled) {{ $attributes->except(['model', 'placeholder', 'disabled', 'options', 'value', 'tags']) }}>
        @foreach (collect($options) as $option)
            @php
                $optionValue = (string) ($option['value'] ?? $option->value ?? '');
            @endphp
            <option value="{{ $optionValue }}" @selected(in_array($optionValue, $selected, true))>{{ $option['label'] ?? $option->label ?? '' }}</option>
        @endforeach
        @foreach ($selected as $current)
            @if (! in_array($current, $optionValues, true))
                <option value="{{ $current }}" selected>{{ $current }}</option>
            @endif
        @endforeach
    </select>
</div>
