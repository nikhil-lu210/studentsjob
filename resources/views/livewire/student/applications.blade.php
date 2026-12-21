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
            <x-ui.card class="space-y-4">
                <div class="flex flex-col gap-3 border-b border-hairline pb-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        @if ($application->jobListing)
                            <x-ui.entity-link :href="route('student.jobs.show', $encoder->encode($application->jobListing->id))" class="font-semibold">{{ $application->jobListing->title }}</x-ui.entity-link>
                        @else
                            <p class="font-semibold text-ink">—</p>
                        @endif
                        <p class="mt-1 text-xs text-muted">{{ $application->jobListing?->company_name }} · {{ $application->jobListing?->location }}</p>
                        <p class="mt-1 text-xs text-muted"><x-job.facts :listing="$application->jobListing" /></p>
                        <p class="mt-1 text-xs text-muted">{{ __('Applied :when', ['when' => $application->created_at?->timezone(config('app.timezone'))->format('j M Y')]) }}</p>
                    </div>
                    <div class="flex shrink-0 flex-col items-start gap-2 sm:items-end">
                        <x-ui.badge tone="subtle">{{ $application->status->label() }}</x-ui.badge>
                        @if ($application->status === \App\Enums\ApplicationStatus::Offered)
                            <p class="text-xs text-muted">
                                {{ __(':hours hrs/wk', ['hours' => $application->offered_hours_per_week ?? $application->jobListing?->scheduled_hours_per_week]) }}
                                <span class="opacity-40">·</span>
                                {{ __('Starts :date', ['date' => optional($application->offer_starts_on)->format('d M Y') ?: '—']) }}
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" wire:click="accept({{ $application->id }})" class="px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Accept offer') }}</button>
                                <button type="button" wire:click="decline({{ $application->id }})" class="px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">{{ __('Decline offer') }}</button>
                            </div>
                            @error('application')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        @endif
                        @if ($application->status->allowsWithdraw())
                            <button type="button" wire:click="withdraw({{ $application->id }})" class="text-xs font-mono underline underline-offset-4">{{ __('Withdraw') }}</button>
                        @endif
                        @if ($application->status === \App\Enums\ApplicationStatus::Accepted)
                            @if ($leavingId === $application->id)
                                <div class="w-full max-w-xs space-y-2 text-left">
                                    <x-form.label>{{ __('Why are you leaving?') }}</x-form.label>
                                    <x-form.textarea wire:model="leaveReason" rows="2" />
                                    <x-form.error name="leaveReason" />
                                    <div class="flex flex-wrap gap-2">
                                        <x-form.button type="button" variant="danger" wire:click="leave({{ $application->id }})">{{ __('Leave this job') }}</x-form.button>
                                        <x-form.button type="button" variant="secondary" wire:click="cancelLeaving">{{ __('Cancel') }}</x-form.button>
                                    </div>
                                </div>
                            @else
                                <x-form.button type="button" variant="danger" wire:click="startLeaving({{ $application->id }})">{{ __('Leave this job') }}</x-form.button>
                            @endif
                        @endif
                    </div>
                </div>

                <x-student.application-pipeline :application="$application" />

                @if ($application->internship_awaiting_confirmation)
                    <p class="text-xs text-amber-950 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">{{ __('Accepted — awaiting Career Office confirmation before hours count.') }}</p>
                @endif

                @if ($application->rejection_reason)
                    <p class="text-xs text-ink/90">{{ $application->rejection_reason }}</p>
                @endif
            </x-ui.card>
        @empty
            <x-ui.card class="text-center py-10">
                <p class="text-sm text-muted">{{ __('No applications yet. Apply from a job detail page.') }}</p>
            </x-ui.card>
        @endforelse
    </div>
</div>
