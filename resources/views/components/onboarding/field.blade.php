@props([
    'label',
    'error' => null,
    'hint' => null,
])

<div {{ $attributes->class('space-y-1.5') }}>
    <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
        {{ $label }}
    </label>
    {{ $slot }}
    @if ($hint)
        <p class="text-xs text-muted leading-relaxed">{{ $hint }}</p>
    @endif
    @if ($error)
        <p class="text-xs text-red-700">{{ $error }}</p>
    @endif
</div>
