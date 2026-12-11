@props([
    'required' => false,
])

<label {{ $attributes->class('block font-mono text-[11px] uppercase tracking-wider text-muted') }}>
    {{ $slot }}@if ($required) <span class="text-red-600" aria-hidden="true">*</span>@endif
</label>