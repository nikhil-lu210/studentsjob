@props(['href'])

<a
    href="{{ $href }}"
    wire:navigate
    {{ $attributes->class('text-ink underline decoration-transparent underline-offset-4 hover:decoration-ink') }}
>
    {{ $slot }}
</a>
