<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Listing oversight') }}</span>
            <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">{{ __('Jobs') }}</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['published' => 'LIVE', 'reported' => 'REPORTED', 'paused' => 'PAUSED', 'all' => 'ALL'] as $key => $label)
                <button
                    type="button"
                    wire:click="$set('filter', '{{ $key }}')"
                    @class([
                        'px-3.5 py-2 text-xs font-mono rounded-lg border shadow-soft transition-colors',
                        'bg-ink text-paper border-ink' => $filter === $key,
                        'bg-paper text-ink border-hairline hover:border-ink' => $filter !== $key,
                    ])
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="space-y-3">
        @forelse ($listings as $listing)
            @php $hash = $encoder->encode($listing->id); @endphp
            <x-ui.card class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-ui.badge tone="subtle">{{ strtoupper($listing->lifecycle_status->label()) }}</x-ui.badge>
                        @if ($listing->reports_count ?? $listing->reports->count())
                            <x-ui.badge tone="ink">{{ __('REPORTED') }} ×{{ $listing->reports->count() }}</x-ui.badge>
                        @endif
                    </div>
                    <h2 class="text-base font-semibold text-ink">{{ $listing->title }}</h2>
                    <p class="text-xs text-muted">
                        {{ $listing->company_name }} · {{ $listing->location }} · {{ $listing->sector?->name }}
                    </p>
                </div>
                @if ($listing->is_published)
                    <button
                        type="button"
                        wire:click="unpublish('{{ $hash }}')"
                        wire:confirm="{{ __('Unpublish this listing for students?') }}"
                        class="px-3.5 py-2 text-xs font-mono bg-ink text-paper rounded-lg shrink-0"
                    >
                        {{ __('Unpublish') }}
                    </button>
                @endif
            </x-ui.card>
        @empty
            <x-ui.card class="py-10 text-center text-sm text-muted">{{ __('No listings in this filter.') }}</x-ui.card>
        @endforelse
    </div>
</div>
