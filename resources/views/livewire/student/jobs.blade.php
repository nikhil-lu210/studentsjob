@php
    $filterOptions = [
        'all' => 'ALL',
        'full-time' => 'FULL-TIME',
        'part-time' => 'PART-TIME (≤20H)',
        'visa' => 'SPONSORSHIP',
        'saved' => 'SAVED',
    ];
    $filteredJobs = $jobs->filter(function (array $job) use ($filter) {
        return match ($filter) {
            'all' => true,
            'saved' => in_array('saved', $job['filter'] ?? [], true),
            default => in_array($filter, $job['filter'] ?? [], true),
        };
    });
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
                    @if ($key === 'all')
                        ({{ str_pad((string) $jobs->count(), 2, '0', STR_PAD_LEFT) }})
                    @endif
                </button>
            @endforeach
        </div>
    </div>

    <x-ui.card class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
        <p class="text-sm text-muted font-mono text-[11px] flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-ink"></span>
            SHOWING ELIGIBLE ROLES FIRST — LOCKED ROLES REQUIRE SPONSORSHIP OR FULL-TIME RIGHTS
        </p>
    </x-ui.card>

    <div class="space-y-3.5">
        @forelse ($filteredJobs as $job)
            @php
                $hasApplied = $applications->contains(fn ($app) => $app['role'] === $job['title']);
                $eligible = (bool) ($job['eligible'] ?? false);
            @endphp
            @if ($eligible)
                <a
                    href="{{ route('student.jobs.show', ['hash' => $job['hash']]) }}"
                    wire:navigate
                    class="block p-5 sm:p-6 bg-paper border border-hairline rounded-2xl shadow-soft transition-all hover:shadow-card hover:border-ink/40"
                    data-test="job-card-{{ $job['id'] }}"
                >
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-2 max-w-2xl">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-ui.badge :tone="$job['visa'] ? 'ink' : 'subtle'">{{ strtoupper($job['type']) }}</x-ui.badge>
                                <span class="font-mono text-[11px] text-muted">{{ $job['institute'] }}</span>
                            </div>
                            <h3 class="text-lg font-semibold text-ink">{{ $job['title'] }}</h3>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                <span class="font-medium text-ink">{{ $job['company'] }}</span>
                                <span>•</span>
                                <span>{{ $job['location'] }}</span>
                                <span>•</span>
                                <span class="font-mono text-ink">{{ $job['salary'] }}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between lg:justify-end gap-3 pt-3 lg:pt-0 border-t lg:border-t-0 border-hairline shrink-0">
                            @if (in_array('saved', $job['filter'] ?? [], true))
                                <span class="px-3 py-2 text-xs font-mono rounded-lg border border-hairline bg-subtle text-ink">★ SAVED</span>
                            @endif
                            @if ($hasApplied)
                                <x-ui.badge tone="subtle">✓ APPLIED</x-ui.badge>
                            @else
                                <x-ui.badge tone="ink">VIEW &amp; APPLY →</x-ui.badge>
                            @endif
                        </div>
                    </div>
                </a>
            @else
                <article class="p-5 sm:p-6 bg-paper border border-hairline rounded-2xl shadow-soft opacity-60 cursor-not-allowed">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-2 max-w-2xl">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-ui.badge :tone="$job['visa'] ? 'ink' : 'subtle'">{{ strtoupper($job['type']) }}</x-ui.badge>
                                <x-ui.badge tone="subtle">🔒 LOCKED</x-ui.badge>
                                <span class="font-mono text-[11px] text-muted">{{ $job['institute'] }}</span>
                            </div>
                            <h3 class="text-lg font-semibold text-ink">{{ $job['title'] }}</h3>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                <span class="font-medium text-ink">{{ $job['company'] }}</span>
                                <span>•</span>
                                <span>{{ $job['location'] }}</span>
                                <span>•</span>
                                <span class="font-mono text-ink">{{ $job['salary'] }}</span>
                            </div>
                            <p class="text-[11px] font-mono text-muted">Not eligible under current term-time work-right seal.</p>
                        </div>
                        <div class="shrink-0">
                            <x-ui.badge tone="subtle">INELIGIBLE</x-ui.badge>
                        </div>
                    </div>
                </article>
            @endif
        @empty
            <x-ui.card class="text-center space-y-3 py-12">
                <p class="font-mono text-xs text-muted">No verified jobs match your current filter.</p>
                <button type="button" wire:click="$set('filter', 'all')" class="px-4 py-2 bg-ink text-paper text-xs font-mono rounded-lg">
                    SHOW ALL VERIFIED JOBS
                </button>
            </x-ui.card>
        @endforelse
    </div>
</div>
