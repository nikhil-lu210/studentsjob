@php
    $filterOptions = [
        'all' => 'ALL',
        'part_time' => 'PART-TIME',
        'full_time' => 'FULL-TIME',
        'internship' => 'INTERNSHIP',
        'sponsorship' => 'SPONSORSHIP',
    ];
@endphp

<div class="max-w-7xl mx-auto space-y-6">
    <x-student.documents-apply-gate :profile="$studentProfile ?? null" />

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-xs text-muted uppercase tracking-wider">Campus-Vetted Feed</span>
            <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">All Verified Jobs</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach ($filterOptions as $key => $label)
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

    <x-ui.card class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
        <p class="text-sm text-muted font-mono text-[11px] flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-ink"></span>
            SHOWING PUBLISHED ROLES — LOCKED ROLES ARE NOT OPEN FOR STUDENT APPLICATIONS YET
        </p>
    </x-ui.card>

    <div class="space-y-3.5">
        @forelse ($jobs as $job)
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
                                <x-ui.badge :tone="$job->sponsorship_offered ? 'ink' : 'subtle'">{{ strtoupper($job->employment_type->label()) }}</x-ui.badge>
                                <span class="font-mono text-[11px] text-muted">{{ $job->sector?->name }}</span>
                            </div>
                            <h3 class="text-lg font-semibold text-ink">{{ $job->title }}</h3>
                            @if (filled($job->summary))
                                <p class="text-sm text-muted leading-relaxed">{{ $job->summary }}</p>
                            @endif
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                <span class="font-medium text-ink">{{ $job->company_name }}</span>
                                <span>•</span>
                                <span>{{ $job->location }}</span>
                                <span>•</span>
                                <span class="font-mono text-ink">{{ $job->payLabel() }}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between lg:justify-end gap-3 pt-3 lg:pt-0 border-t lg:border-t-0 border-hairline shrink-0">
                            <x-ui.badge tone="ink">VIEW →</x-ui.badge>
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
                                <x-ui.badge :tone="$job->sponsorship_offered ? 'ink' : 'subtle'">{{ strtoupper($job->employment_type->label()) }}</x-ui.badge>
                                <x-ui.badge tone="subtle">LOCKED</x-ui.badge>
                                <span class="font-mono text-[11px] text-muted">{{ $job->sector?->name }}</span>
                            </div>
                            <h3 class="text-lg font-semibold text-ink">{{ $job->title }}</h3>
                            @if (filled($job->summary))
                                <p class="text-sm text-muted leading-relaxed">{{ $job->summary }}</p>
                            @endif
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                <span class="font-medium text-ink">{{ $job->company_name }}</span>
                                <span>•</span>
                                <span>{{ $job->location }}</span>
                                <span>•</span>
                                <span class="font-mono text-ink">{{ $job->payLabel() }}</span>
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
            <x-ui.card class="text-center space-y-3 py-12">
                <p class="font-mono text-xs text-muted">No published jobs match this filter.</p>
                <button type="button" wire:click="$set('filter', 'all')" class="px-4 py-2 bg-ink text-paper text-xs font-mono rounded-lg">
                    SHOW ALL JOBS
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
