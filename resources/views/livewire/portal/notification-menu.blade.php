<div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
    <button
        type="button"
        class="relative p-2.5 rounded-lg border border-hairline bg-paper shadow-soft"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-label="{{ __('Notifications') }}"
    >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 11-6 0" />
        </svg>
        @if ($unread > 0)
            <span class="absolute top-1.5 right-1.5 min-w-4 rounded-full bg-ink px-1 text-center font-mono text-[9px] leading-4 text-paper">{{ $unread }}</span>
        @endif
    </button>
        <div x-show="open" x-cloak class="absolute right-0 z-40 mt-2 w-80 overflow-hidden rounded-xl border border-hairline bg-paper shadow-dropdown">
            <div class="flex items-center justify-between gap-3 border-b border-hairline px-4 py-3">
                <span class="text-sm font-semibold text-ink">{{ __('Notifications') }}</span>
                @if ($unread > 0)
                    <span class="rounded bg-ink px-1.5 py-0.5 font-mono text-[10px] text-paper">{{ __(':count new', ['count' => $unread]) }}</span>
                @endif
            </div>
            <div class="max-h-80 divide-y divide-hairline overflow-y-auto text-sm">
                @forelse ($items as $item)
                    @php $isNew = $item->read_at === null; @endphp
                    <button type="button" wire:click="markRead('{{ $item->id }}')" class="block w-full px-4 py-3 text-left hover:bg-subtle {{ $isNew ? 'bg-subtle' : '' }}">
                        <span class="flex items-start justify-between gap-3">
                            <span class="font-medium {{ $isNew ? 'text-ink' : 'text-muted' }}">{{ $item->data['title'] ?? __('Update') }}</span>
                            @if ($isNew)
                                <span class="shrink-0 rounded bg-ink px-1.5 py-0.5 font-mono text-[10px] uppercase tracking-wider text-paper">{{ __('New') }}</span>
                            @endif
                        </span>
                        <span class="mt-1 block text-xs {{ $isNew ? 'text-ink' : 'text-muted' }}">{{ $item->data['body'] ?? '' }}</span>
                        <span class="mt-1 block font-mono text-[10px] text-muted">{{ $item->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') }}</span>
                    </button>
                @empty
                    <p class="px-4 py-6 text-sm text-muted">{{ __('No notifications yet.') }}</p>
                @endforelse
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-hairline px-4 py-3">
                <button type="button" wire:click="markAllRead" class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2 {{ $unread === 0 ? 'pointer-events-none text-muted' : '' }}" @disabled($unread === 0)>{{ __('Mark all as read') }}</button>
                <a href="{{ route('notifications') }}" wire:navigate class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2">{{ __('See all') }}</a>
            </div>
        </div>
</div>
