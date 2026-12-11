@props([
    'model',
    'value' => null,
    'placeholder' => null,
    'disabled' => false,
])

@php
    $placeholder = $placeholder ?? __('Select time');
    $inputClasses = 'js-form-timepicker w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg bg-paper focus:border-ink focus:outline-none disabled:opacity-60 cursor-pointer';
@endphp

<div
    wire:ignore
    class="js-enhanced-picker relative"
    data-wire-model="{{ $model }}"
    data-mode="time"
>
    <svg class="pointer-events-none absolute left-3 top-1/2 z-10 h-4 w-4 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l3.5 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
    </svg>
    <input
        type="text"
        class="{{ $inputClasses }} pl-10"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        @disabled($disabled)
        readonly
        {{ $attributes->except(['model', 'value', 'placeholder', 'disabled']) }}
    />
</div>
