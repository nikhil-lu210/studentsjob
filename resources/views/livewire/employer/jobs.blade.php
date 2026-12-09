<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Your listings') }}</span>
            <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">{{ __('Jobs') }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach (['all' => 'ALL', 'draft' => 'DRAFT', 'published' => 'LIVE', 'paused' => 'PAUSED', 'closed' => 'CLOSED'] as $key => $label)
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
            <a
                href="{{ route('employer.jobs.create') }}"
                wire:navigate
                class="px-3.5 py-2 text-xs font-mono bg-ink text-paper rounded-lg shadow-soft hover:bg-neutral-800"
            >
                {{ __('Post a job') }}
            </a>
        </div>
    </div>

    @if ($listings->isEmpty())
        <x-ui.card class="space-y-4 text-center py-12">
            <h2 class="text-lg font-semibold text-ink">{{ __('Nothing here yet') }}</h2>
            <p class="text-sm text-muted">{{ __('Post a job to create your first draft.') }}</p>
            <a
                href="{{ route('employer.jobs.create') }}"
                wire:navigate
                class="inline-flex px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl"
            >
                {{ __('Post a job') }}
            </a>
        </x-ui.card>
    @else
        <div class="space-y-3">
            @foreach ($listings as $listing)
                @php $hash = $encoder->encode($listing->id); @endphp
                <x-ui.card class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-ui.badge tone="subtle">{{ strtoupper($listing->lifecycle_status->label()) }}</x-ui.badge>
                            <span class="font-mono text-[10px] text-muted">{{ $listing->employment_type->label() }}</span>
                        </div>
                        <h2 class="text-base font-semibold text-ink">{{ $listing->title }}</h2>
                        <p class="text-xs text-muted">
                            {{ $listing->location }} · {{ $listing->scheduled_hours_per_week }} hrs/wk ·
                            {{ __('Deadline') }} {{ $listing->ends_on?->toDateString() ?? '—' }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2 shrink-0">
                        <a href="{{ route('employer.jobs.applicants', $hash) }}" wire:navigate class="px-3 py-2 text-xs font-mono border border-hairline rounded-lg">{{ __('Applicants') }}</a>
                        <a href="{{ route('employer.jobs.edit', $hash) }}" wire:navigate class="px-3 py-2 text-xs font-mono border border-hairline rounded-lg">{{ __('Edit') }}</a>
                        @if ($listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Published && $listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Closed)
                            <button type="button" wire:click="publish('{{ $hash }}')" class="px-3 py-2 text-xs font-mono bg-ink text-paper rounded-lg">{{ __('Publish') }}</button>
                        @endif
                        @if ($listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published)
                            <button type="button" wire:click="pause('{{ $hash }}')" class="px-3 py-2 text-xs font-mono border border-hairline rounded-lg">{{ __('Pause') }}</button>
                        @endif
                        @if ($listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Closed)
                            <button type="button" wire:click="close('{{ $hash }}')" wire:confirm="{{ __('Close this listing permanently?') }}" class="px-3 py-2 text-xs font-mono border border-hairline rounded-lg text-muted">{{ __('Close') }}</button>
                        @endif
                    </div>
                </x-ui.card>
            @endforeach
        </div>
    @endif
</div>
