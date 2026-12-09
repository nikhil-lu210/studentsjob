<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Your pipeline') }}</span>
            <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">{{ __('My applications') }}</h1>
        </div>
        <a href="{{ route('student.offers') }}" wire:navigate class="font-mono text-xs underline underline-offset-4">{{ __('Open offers →') }}</a>
    </div>

    <div class="flex flex-wrap gap-2">
        <button type="button" wire:click="$set('filter', 'all')" @class(['px-3 py-1.5 text-xs font-mono rounded-lg border', 'bg-ink text-paper border-ink' => $filter === 'all', 'border-hairline' => $filter !== 'all'])>ALL</button>
        @foreach ($statuses as $status)
            <button type="button" wire:click="$set('filter', '{{ $status->value }}')" @class(['px-3 py-1.5 text-xs font-mono rounded-lg border', 'bg-ink text-paper border-ink' => $filter === $status->value, 'border-hairline' => $filter !== $status->value])>
                {{ strtoupper($status->label()) }}
            </button>
        @endforeach
    </div>

    <div class="space-y-3">
        @forelse ($applications as $application)
            <x-ui.card class="space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold text-ink">{{ $application->jobListing?->title }}</p>
                        <p class="text-xs text-muted mt-1">{{ $application->jobListing?->company_name }} · {{ $application->jobListing?->location }}</p>
                    </div>
                    <x-ui.badge tone="subtle">{{ strtoupper($application->status->label()) }}</x-ui.badge>
                </div>

                <ol class="flex flex-wrap gap-2 font-mono text-[10px] uppercase tracking-wider text-muted">
                    @foreach (['submitted','viewed','shortlisted','offered','accepted'] as $step)
                        <li @class(['text-ink font-semibold' => $application->status->value === $step || ($step === 'accepted' && in_array($application->status->value, ['declined','rejected','withdrawn'], true))])>
                            {{ $step }}
                        </li>
                    @endforeach
                </ol>

                @if ($application->internship_awaiting_confirmation)
                    <p class="text-xs text-amber-950 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">{{ __('Accepted — awaiting Career Office confirmation before hours count.') }}</p>
                @endif

                @if ($application->rejection_reason)
                    <p class="text-xs text-ink/90">{{ $application->rejection_reason }}</p>
                @endif

                @if ($application->status->allowsWithdraw())
                    <button type="button" wire:click="withdraw({{ $application->id }})" class="text-xs font-mono underline underline-offset-4">{{ __('Withdraw') }}</button>
                @endif
            </x-ui.card>
        @empty
            <x-ui.card class="text-center py-10">
                <p class="text-sm text-muted">{{ __('No applications yet. Apply from a job detail page with a short note.') }}</p>
            </x-ui.card>
        @endforelse
    </div>
</div>
