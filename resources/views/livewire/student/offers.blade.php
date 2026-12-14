<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Decide here') }}</span>
        <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">{{ __('Open offers') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Accept or decline each offer. Compliance is checked again when you accept.') }}</p>
    </div>

    <div class="space-y-3">
        @forelse ($offers as $offer)
            <x-ui.card class="space-y-4">
                <div>
                    @if ($offer->jobListing)
                        <x-ui.entity-link :href="route('student.jobs.show', $encoder->encode($offer->jobListing->id))" class="font-semibold">{{ $offer->jobListing->title }}</x-ui.entity-link>
                    @else
                        <p class="font-semibold text-ink">—</p>
                    @endif
                    <p class="text-xs text-muted mt-1">{{ $offer->jobListing?->company_name }}</p>
                    <p class="mt-1 text-xs text-muted"><x-job.facts :listing="$offer->jobListing" /></p>
                </div>
                <dl class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <dt class="font-mono text-[10px] uppercase text-muted">{{ __('Weekly hours') }}</dt>
                        <dd class="font-medium text-ink">{{ $offer->offered_hours_per_week }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase text-muted">{{ __('Start date') }}</dt>
                        <dd class="font-medium text-ink">{{ optional($offer->offer_starts_on)->toDateString() }}</dd>
                    </div>
                </dl>
                <div class="flex flex-wrap gap-2">
                    <button type="button" wire:click="accept({{ $offer->id }})" class="px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Accept') }}</button>
                    <button type="button" wire:click="decline({{ $offer->id }})" class="px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">{{ __('Decline') }}</button>
                </div>
            </x-ui.card>
        @empty
            <x-ui.card class="text-center py-10">
                <p class="text-sm text-muted">{{ __('No open offers right now.') }}</p>
            </x-ui.card>
        @endforelse
    </div>
</div>
