@props([
    'title' => null,
    'maxWidth' => 'max-w-lg',
])

<div
    x-data="{ open: @entangle($attributes->wire('model')).live }"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-[80] flex items-center justify-center overflow-hidden p-4"
    @keydown.escape.window="open = false"
>
    <div class="absolute inset-0 bg-black/40 backdrop-blur-[1px]" @click="open = false"></div>
    <div
        x-show="open"
        x-transition
        class="relative flex min-h-0 w-full {{ $maxWidth }} flex-col overflow-hidden rounded-2xl border border-hairline bg-paper shadow-modal"
        style="max-height: calc(100dvh - 2rem)"
    >
        <div class="flex shrink-0 items-center justify-between border-b border-hairline px-5 py-4">
            <h2 class="text-sm font-semibold text-ink">{{ $title }}</h2>
            <button type="button" class="shrink-0 rounded-lg border border-hairline p-2 text-muted hover:text-ink" @click="open = false" aria-label="Close modal">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <div class="min-h-0 flex-1 overflow-y-auto p-5">
            {{ $slot }}
        </div>
        @isset($footer)
            <div class="shrink-0 border-t border-hairline bg-subtle px-5 py-4">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
