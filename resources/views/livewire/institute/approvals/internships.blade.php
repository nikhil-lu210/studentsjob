<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Internship confirmations') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Confirm matches before internship hours count toward weekly caps.') }}</p>
    </div>

    <div class="space-y-3">
        @forelse ($pending as $application)
            <x-ui.card class="space-y-3">
                <p class="font-semibold">{{ $application->studentProfile?->user?->name }}</p>
                <p class="text-xs text-muted">{{ $application->jobListing?->title }} · {{ $application->jobListing?->company_name }}</p>
                <button type="button" wire:click="confirm({{ $application->id }})" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Confirm match') }}</button>
                <textarea wire:model="rejectReason" rows="2" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg"></textarea>
                <button type="button" wire:click="reject({{ $application->id }})" class="px-4 py-2 text-xs font-mono border border-hairline rounded-xl">{{ __('Reject match') }}</button>
            </x-ui.card>
        @empty
            <x-ui.card class="text-center py-10 text-muted">{{ __('No internship matches awaiting confirmation.') }}</x-ui.card>
        @endforelse
    </div>
</div>