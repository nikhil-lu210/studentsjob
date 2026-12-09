<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Career Office') }}</span>
        <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">{{ __('Internship matches') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Confirm before internship hours count toward the weekly cap. Reject with a short reason if the match should not proceed.') }}</p>
    </div>

    <div class="space-y-3">
        @forelse ($pending as $application)
            <x-ui.card class="space-y-3">
                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <div>
                        <p class="font-semibold text-ink">{{ $application->studentProfile?->user?->name }}</p>
                        <p class="text-xs text-muted mt-1">{{ $application->jobListing?->title }} · {{ $application->jobListing?->company_name }}</p>
                        <p class="text-xs text-muted">{{ $application->offered_hours_per_week }}{{ __('h / week from') }} {{ optional($application->offer_starts_on)->toDateString() }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" wire:click="confirm({{ $application->id }})" class="px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Confirm match') }}</button>
                </div>
                <div class="space-y-2">
                    <textarea wire:model="rejectReason" rows="2" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg" placeholder="{{ __('Reason if rejecting') }}"></textarea>
                    @error('reason') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    <button type="button" wire:click="reject({{ $application->id }})" class="px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">{{ __('Reject match') }}</button>
                </div>
            </x-ui.card>
        @empty
            <x-ui.card class="text-center py-10">
                <p class="text-sm text-muted">{{ __('No internship matches awaiting confirmation.') }}</p>
            </x-ui.card>
        @endforelse
    </div>
</div>
