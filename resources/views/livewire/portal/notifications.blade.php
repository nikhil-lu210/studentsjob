<div class="mx-auto w-full max-w-3xl space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Notifications') }}</h1>
            <p class="mt-1.5 text-sm text-muted">
                @if ($unread > 0)
                    {{ __(':count unread. Unread items stay marked until you open them.', ['count' => $unread]) }}
                @else
                    {{ __('Nothing new. Opened items stay in this list.') }}
                @endif
            </p>
        </div>
        <button type="button" wire:click="markAllRead" class="inline-flex h-10 items-center rounded-xl border border-hairline bg-paper px-4 font-mono text-[11px] text-ink hover:border-ink {{ $unread === 0 ? 'pointer-events-none text-muted' : '' }}" @disabled($unread === 0)>{{ __('Mark all as read') }}</button>
    </div>

    <x-ui.card :padding="false" class="overflow-hidden">
        <div class="divide-y divide-hairline">
            @forelse ($notifications as $item)
                @php $isNew = $item->read_at === null; @endphp
                <button type="button" wire:click="markRead('{{ $item->id }}')" class="block w-full px-5 py-4 text-left hover:bg-subtle {{ $isNew ? 'bg-subtle' : '' }}">
                    <span class="flex items-start justify-between gap-3">
                        <span class="font-medium {{ $isNew ? 'text-ink' : 'text-muted' }}">{{ $item->data['title'] ?? __('Update') }}</span>
                        @if ($isNew)
                            <span class="shrink-0 rounded bg-ink px-1.5 py-0.5 font-mono text-[10px] uppercase tracking-wider text-paper">{{ __('New') }}</span>
                        @endif
                    </span>
                    <span class="mt-1 block text-sm {{ $isNew ? 'text-ink' : 'text-muted' }}">{{ $item->data['body'] ?? '' }}</span>
                    <span class="mt-1 block font-mono text-[10px] text-muted">{{ $item->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') }}</span>
                </button>
            @empty
                <p class="px-5 py-8 text-sm text-muted">{{ __('No notifications yet.') }}</p>
            @endforelse
        </div>
        @if ($notifications->hasPages())
            <div class="border-t border-hairline px-5 py-3">
                {{ $notifications->onEachSide(1)->links('ui.data-table-pagination') }}
            </div>
        @endif
    </x-ui.card>
</div>
