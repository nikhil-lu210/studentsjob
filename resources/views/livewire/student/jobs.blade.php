@php
    $typeOptions = [
        'all' => __('All'),
        'part_time' => __('Part-time'),
        'full_time' => __('Full-time'),
        'internship' => __('Internship'),
    ];
@endphp

<div class="max-w-7xl mx-auto space-y-6">
    <x-student.documents-apply-gate :profile="$studentProfile ?? null" />

    <div>
        <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Campus-vetted feed') }}</span>
        <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">{{ __('Verified jobs') }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('Jobs are ordered by preferred skills, then by your preferred categories and job types, then by publish date. Preferences never hide a job. A job that fails a hard constraint stays visible with that reason.') }}</p>
    </div>

    <section class="space-y-4 rounded-2xl border border-hairline bg-paper p-4 shadow-card sm:p-5">
        <label class="block">
            <span class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Search') }}</span>
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="{{ __('Title, company, or location') }}"
                class="mt-1.5 w-full rounded-lg border border-hairline bg-paper px-3.5 py-2.5 text-sm text-ink placeholder:text-muted focus:border-ink focus:outline-none"
            />
        </label>

        <div>
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Type') }}</p>
            <div class="mt-1.5 flex flex-wrap gap-2">
                @foreach ($typeOptions as $key => $label)
                    <button
                        type="button"
                        wire:click="$set('filter', '{{ $key }}')"
                        @class([
                            'rounded-lg border px-3.5 py-2 text-sm transition-colors',
                            'border-ink bg-ink text-paper' => $filter === $key,
                            'border-hairline bg-paper text-ink hover:border-ink' => $filter !== $key,
                        ])
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-3">
            <label class="block">
                <span class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Hours a week') }}</span>
                <select wire:model.live="hours" class="mt-1.5 w-full rounded-lg border border-hairline bg-paper px-3.5 py-2.5 text-sm text-ink focus:border-ink focus:outline-none">
                    <option value="any">{{ __('Any hours') }}</option>
                    <option value="10">{{ __('Up to 10 hours') }}</option>
                    <option value="20">{{ __('Up to 20 hours') }}</option>
                    <option value="over20">{{ __('More than 20 hours') }}</option>
                </select>
            </label>
            <label class="block">
                <span class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Sector') }}</span>
                <select wire:model.live="sector" class="mt-1.5 w-full rounded-lg border border-hairline bg-paper px-3.5 py-2.5 text-sm text-ink focus:border-ink focus:outline-none">
                    <option value="">{{ __('All sectors') }}</option>
                    @foreach ($sectors as $sectorOption)
                        <option value="{{ $sectorOption->id }}">{{ $sectorOption->name }}</option>
                    @endforeach
                </select>
            </label>
            <div class="block">
                <span class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Sponsorship') }}</span>
                <div class="mt-1.5 flex items-center" style="min-height: 2.625rem;">
                    <x-form.checkbox wire:model.live="sponsorship">{{ __('Visa sponsorship only') }}</x-form.checkbox>
                </div>
            </div>
        </div>
    </section>

    <div class="flex items-center justify-between gap-3 text-sm text-muted">
        <p>{{ trans_choice(':count role|:count roles', $jobs->total(), ['count' => $jobs->total()]) }}</p>
        @if ($filtersActive)
            <button type="button" wire:click="clearFilters" class="font-mono text-[11px] text-ink underline underline-offset-4">{{ __('Clear filters') }}</button>
        @endif
    </div>

    <div class="space-y-3.5">
        @forelse ($jobs as $job)
            @php $application = $applications->get($job->id); @endphp
            @if ($job->is_student_eligible)
                <a
                    href="{{ route('student.jobs.show', ['hash' => $job->hash]) }}"
                    wire:navigate
                    class="block p-5 sm:p-6 bg-paper border border-hairline rounded-2xl shadow-soft transition-all hover:shadow-card hover:border-ink/40"
                    data-test="job-card-{{ $job->id }}"
                >
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-2 max-w-2xl">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-ui.badge :tone="$job->sponsorship_offered ? 'ink' : 'subtle'">{{ strtoupper($job->roleKindLabel()) }}</x-ui.badge>
                                @if ($application)
                                    <x-ui.badge tone="ink">{{ __('Already applied') }} · {{ $application->status->label() }}</x-ui.badge>
                                @else
                                    <x-ui.badge tone="subtle">{{ __('Not applied') }}</x-ui.badge>
                                @endif
                                <span class="font-mono text-[11px] text-muted">{{ $job->sector?->name }}</span>
                                @if ($job->constraint_reason)
                                    <x-ui.badge tone="subtle">{{ __('Hard constraint') }}</x-ui.badge>
                                @endif
                            </div>
                            <h3 class="text-lg font-semibold text-ink">{{ $job->title }}</h3>
                            @if ($job->constraint_reason)
                                <p class="text-sm text-muted leading-relaxed">{{ $job->constraint_reason }}</p>
                            @endif
                            @if (filled($job->summary))
                                <p class="text-sm text-muted leading-relaxed">{{ $job->summary }}</p>
                            @endif
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                <span class="font-medium text-ink">{{ $job->company_name }}</span>
                                <span>•</span>
                                <span>{{ $job->location }}</span>
                                <span>•</span>
                                <span class="font-mono text-ink">{{ $job->payLabel() }}</span>
                                <span>•</span>
                                <span>{{ $job->scheduled_hours_per_week }} {{ __('h / week') }}</span>
                                <span>•</span>
                                <span>{{ trans_choice(':count place left|:count places left', $job->placesRemaining(), ['count' => $job->placesRemaining()]) }}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between lg:justify-end gap-3 pt-3 lg:pt-0 border-t lg:border-t-0 border-hairline shrink-0">
                            <x-ui.badge tone="ink">{{ $application ? __('VIEW APPLICATION →') : __('VIEW →') }}</x-ui.badge>
                        </div>
                    </div>
                </a>
            @else
                <article
                    class="p-5 sm:p-6 bg-paper border border-hairline rounded-2xl shadow-soft opacity-60"
                    data-test="job-card-locked-{{ $job->id }}"
                >
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-2 max-w-2xl">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-ui.badge :tone="$job->sponsorship_offered ? 'ink' : 'subtle'">{{ strtoupper($job->roleKindLabel()) }}</x-ui.badge>
                                <x-ui.badge tone="subtle">LOCKED</x-ui.badge>
                                @if ($application)
                                    <x-ui.badge tone="ink">{{ __('Already applied') }} · {{ $application->status->label() }}</x-ui.badge>
                                @else
                                    <x-ui.badge tone="subtle">{{ __('Not applied') }}</x-ui.badge>
                                @endif
                                <span class="font-mono text-[11px] text-muted">{{ $job->sector?->name }}</span>
                                @if ($job->constraint_reason)
                                    <x-ui.badge tone="subtle">{{ __('Hard constraint') }}</x-ui.badge>
                                @endif
                            </div>
                            <h3 class="text-lg font-semibold text-ink">{{ $job->title }}</h3>
                            @if ($job->constraint_reason)
                                <p class="text-sm text-muted leading-relaxed">{{ $job->constraint_reason }}</p>
                            @endif
                            @if (filled($job->summary))
                                <p class="text-sm text-muted leading-relaxed">{{ $job->summary }}</p>
                            @endif
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                <span class="font-medium text-ink">{{ $job->company_name }}</span>
                                <span>•</span>
                                <span>{{ $job->location }}</span>
                                <span>•</span>
                                <span class="font-mono text-ink">{{ $job->payLabel() }}</span>
                                <span>•</span>
                                <span>{{ $job->scheduled_hours_per_week }} {{ __('h / week') }}</span>
                                <span>•</span>
                                <span>{{ trans_choice(':count place left|:count places left', $job->placesRemaining(), ['count' => $job->placesRemaining()]) }}</span>
                            </div>
                            <p class="text-[11px] font-mono text-muted">This role isn’t open for student applications right now.</p>
                        </div>
                        <div class="shrink-0">
                            <x-ui.badge tone="subtle">NOT OPEN</x-ui.badge>
                        </div>
                    </div>
                </article>
            @endif
        @empty
            <x-ui.card class="space-y-3 py-12 text-center">
                <p class="text-sm text-muted">{{ __('No roles match these filters.') }}</p>
                <button type="button" wire:click="clearFilters" class="rounded-lg bg-ink px-4 py-2 font-mono text-xs text-paper">
                    {{ __('Clear filters') }}
                </button>
            </x-ui.card>
        @endforelse
    </div>

    @if ($jobs->hasPages())
        <div class="pt-2">
            {{ $jobs->links() }}
        </div>
    @endif
</div>
