<div class="mx-auto max-w-7xl space-y-6">
    <x-student.documents-apply-gate :profile="$studentProfile ?? null" />

    <div>
        <span class="font-mono text-xs uppercase tracking-wider text-muted">{{ __('Rule-based ranking') }}</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ __('Recommendations') }}</h1>
        <p class="mt-1.5 max-w-3xl text-sm text-muted">
            {{ __('Only jobs that pass the hard eligibility checks are ranked. The overall score is :skills% skills and :preferences% preferences. Preferences never make an ineligible job appear here.', ['skills' => $skillsPercent, 'preferences' => $preferencesPercent]) }}
        </p>
    </div>

    <section class="space-y-3.5">
        <h2 class="text-sm font-semibold text-ink">{{ __('Eligible jobs') }}</h2>

        @forelse ($recommended as $row)
            @php $job = $row['listing']; @endphp
            <a
                href="{{ route('student.jobs.show', ['hash' => $row['hash']]) }}"
                wire:navigate
                class="block rounded-2xl border border-hairline bg-paper p-5 shadow-soft transition-all hover:border-ink/40 hover:shadow-card sm:p-6"
                data-test="recommended-job-{{ $job->id }}"
            >
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start">
                    <div class="max-w-2xl space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-ui.badge :tone="$job->sponsorship_offered ? 'ink' : 'subtle'">{{ strtoupper($job->roleKindLabel()) }}</x-ui.badge>
                            <span class="font-mono text-[11px] text-muted">{{ $job->sector?->name }}</span>
                        </div>
                        <h3 class="text-lg font-semibold text-ink">{{ $job->title }}</h3>
                        <p class="text-sm text-muted">{{ $row['reason'] }}</p>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                            <span class="font-medium text-ink">{{ $job->company_name }}</span>
                            <span>•</span>
                            <span>{{ $job->location }}</span>
                        </div>
                    </div>
                    <div class="shrink-0 text-left lg:text-right">
                        <p class="font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Overall') }}</p>
                        <p class="text-2xl font-semibold tracking-tight text-ink">{{ number_format($row['overall_score'], 0) }}</p>
                        <p class="mt-1 font-mono text-[11px] text-muted">
                            {{ __('Skills :score', ['score' => number_format($row['skills_score'], 0)]) }}
                            ·
                            {{ __('Preferences :score', ['score' => number_format($row['preferences_score'], 0)]) }}
                        </p>
                    </div>
                </div>
            </a>
        @empty
            <x-ui.card class="py-10 text-center">
                <p class="text-sm text-muted">{{ __('No eligible jobs to recommend right now.') }}</p>
            </x-ui.card>
        @endforelse
    </section>

    <section class="space-y-3.5">
        <h2 class="text-sm font-semibold text-ink">{{ __('Not eligible') }}</h2>
        <p class="text-sm text-muted">{{ __('These jobs stay visible so you can read the hard-constraint reason. They are not ranked.') }}</p>

        @forelse ($excluded as $row)
            @php $job = $row['listing']; @endphp
            <article
                class="rounded-2xl border border-hairline bg-paper p-5 shadow-soft sm:p-6"
                data-test="excluded-job-{{ $job->id }}"
            >
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge tone="subtle">{{ strtoupper($job->roleKindLabel()) }}</x-ui.badge>
                    <span class="font-mono text-[11px] text-muted">{{ $job->sector?->name }}</span>
                </div>
                <h3 class="mt-2 text-lg font-semibold text-ink">{{ $job->title }}</h3>
                <p class="mt-1 text-sm text-muted">{{ $row['reason'] }}</p>
                <a href="{{ route('student.jobs.show', ['hash' => $row['hash']]) }}" wire:navigate class="mt-3 inline-block font-mono text-[11px] text-ink underline underline-offset-4">
                    {{ __('Open job') }}
                </a>
            </article>
        @empty
            <p class="text-sm text-muted">{{ __('No excluded jobs to show.') }}</p>
        @endforelse
    </section>
</div>
