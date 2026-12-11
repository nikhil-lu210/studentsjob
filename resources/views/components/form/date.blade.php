@props([
    'model',
    'value' => null,
    'placeholder' => null,
    'disabled' => false,
    'min' => null,
    'max' => null,
])

@php
    $placeholder = $placeholder ?? __('Select date');
    $inputClasses = 'js-form-datepicker w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg bg-paper focus:border-ink focus:outline-none disabled:opacity-60 cursor-pointer';
@endphp

<div
    wire:ignore
    class="js-enhanced-picker relative"
    data-wire-model="{{ $model }}"
    data-mode="date"
    @if ($min) data-min="{{ $min }}" @endif
    @if ($max) data-max="{{ $max }}" @endif
>
    <svg class="pointer-events-none absolute left-3 top-1/2 z-10 h-4 w-4 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M4.5 6.75h15A1.5 1.5 0 0 1 21 8.25v11.25A1.5 1.5 0 0 1 19.5 21h-15A1.5 1.5 0 0 1 3 19.5V8.25A1.5 1.5 0 0 1 4.5 6.75Z" />
    </svg>
    <input
        type="text"
        class="{{ $inputClasses }} pl-10"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        @disabled($disabled)
        readonly
        {{ $attributes->except(['model', 'value', 'placeholder', 'disabled', 'min', 'max']) }}
    />
</div>
