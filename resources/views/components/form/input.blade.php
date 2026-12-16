@props([
    'type' => 'text',
])

<input
    type="{{ $type }}"
    {{ $attributes->class('w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg bg-paper focus:border-ink focus:outline-none disabled:opacity-60') }}
/>