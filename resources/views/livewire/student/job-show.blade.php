@php
    $eligible = (bool) $job->is_student_eligible;
    $responsibilities = $job->responsibilities ?? [];
    $requirements = $job->requirements ?? [];
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <x-student.documents-apply-gate :profile="$studentProfile ?? null" />

    <div class="flex flex-wrap items-center justify-between gap-3">
        <a
            href="{{ route('student.jobs') }}"
            wire:navigate
            class="inline-flex items-center gap-2 text-xs font-mono text-muted hover:text-ink underline underline-offset-4"
        >
            ← {{ __('Back to jobs') }}
        </a>
        <span class="font-mono text-[11px] text-muted uppercase tracking-wider">Campus-vetted role</span>
    </div>

    <x-ui.card class="space-y-6">
        <div class="space-y-3">
            <div class="flex flex-wrap items-center gap-2">
                <x-ui.badge :tone="$job->sponsorship_offered ? 'ink' : 'subtle'">{{ strtoupper($job->employment_type->label()) }}</x-ui.badge>
                @if (! $eligible)
                    <x-ui.badge tone="subtle">🔒 LOCKED</x-ui.badge>
                @endif
                @if ($job->sponsorship_offered)
                    <x-ui.badge tone="subtle">SPONSORSHIP</x-ui.badge>
                @endif
            </div>

            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-ink">{{ $job->title }}</h1>
            <p class="text-sm text-muted">
                <span class="font-medium text-ink">{{ $job->company_name }}</span>
                <span class="mx-1.5">•</span>
                {{ $job->location }}
                <span class="mx-1.5">•</span>
                <span class="font-mono text-ink">{{ $job->payLabel() }}</span>
            </p>
        </div>

        <div class="grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl border border-hairline bg-subtle/70 px-4 py-3">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">Hours a week</p>
                <p class="mt-1 text-sm font-medium text-ink">{{ $job->scheduled_hours_per_week }}</p>
            </div>
            <div class="rounded-xl border border-hairline bg-subtle/70 px-4 py-3">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">Sector</p>
                <p class="mt-1 text-sm font-medium text-ink">{{ $job->sector?->name }}</p>
            </div>
            <div class="rounded-xl border border-hairline bg-subtle/70 px-4 py-3">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">Eligibility</p>
                <p class="mt-1 text-sm font-medium text-ink">
                    @if (! $eligible)
                        This role isn’t open for student applications right now.
                    @elseif ($canApply)
                        Documents approved — you can prepare to apply
                    @else
                        Documents under review
                    @endif
                </p>
            </div>
        </div>

        <div class="space-y-2">
            <h2 class="text-sm font-semibold text-ink">{{ __('Role overview') }}</h2>
            <p class="text-sm text-ink/90 leading-relaxed">{{ $job->description }}</p>
        </div>

        @if (count($responsibilities) > 0)
            <div class="space-y-2">
                <h2 class="text-sm font-semibold text-ink">{{ __('Responsibilities') }}</h2>
                <ul class="list-disc space-y-1.5 pl-5 text-sm text-ink/90 leading-relaxed">
                    @foreach ($responsibilities as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (count($requirements) > 0)
            <div class="space-y-2">
                <h2 class="text-sm font-semibold text-ink">{{ __('Requirements') }}</h2>
                <ul class="list-disc space-y-1.5 pl-5 text-sm text-ink/90 leading-relaxed">
                    @foreach ($requirements as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-col-reverse gap-3 border-t border-hairline pt-5 sm:flex-row sm:items-center sm:justify-between">
            <a
                href="{{ route('student.jobs') }}"
                wire:navigate
                class="inline-flex items-center justify-center rounded-lg border border-hairline bg-paper px-4 py-2.5 text-xs font-mono text-ink shadow-soft hover:border-ink transition-all"
            >
                {{ __('Back to list') }}
            </a>

            <div class="flex flex-wrap gap-2 sm:justify-end">
                @if (! $eligible)
                    <p class="max-w-md rounded-lg border border-hairline bg-subtle px-4 py-2.5 text-xs text-ink leading-relaxed">
                        {{ __('This role isn’t open for student applications right now.') }}
                    </p>
                @elseif (! $canApply)
                    <p class="max-w-md rounded-lg border border-hairline bg-subtle px-4 py-2.5 text-xs text-ink leading-relaxed">
                        {{ \App\Support\Student\StudentCanApply::APPLY_BLOCKED_MESSAGE }}
                    </p>
                @elseif ($applicationsLive)
                    <p class="max-w-md rounded-lg border border-hairline bg-subtle px-4 py-2.5 text-xs text-ink leading-relaxed">
                        {{ \App\Actions\Student\ApplyToJob::NOT_PERSISTED_MESSAGE }}
                    </p>
                @else
                    <p class="max-w-md rounded-lg border border-hairline bg-subtle px-4 py-2.5 text-xs text-ink leading-relaxed">
                        {{ \App\Actions\Student\ApplyToJob::NOT_LIVE_MESSAGE }}
                    </p>
                @endif
            </div>
        </div>
    </x-ui.card>
</div>
