@php
    $eligible = (bool) ($job['eligible'] ?? false);
    $responsibilities = $job['responsibilities'] ?? [];
    $requirements = $job['requirements'] ?? [];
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
                <x-ui.badge :tone="$job['visa'] ? 'ink' : 'subtle'">{{ strtoupper($job['type']) }}</x-ui.badge>
                @if (! $eligible)
                    <x-ui.badge tone="subtle">🔒 LOCKED</x-ui.badge>
                @elseif ($hasApplied)
                    <x-ui.badge tone="subtle">✓ APPLIED</x-ui.badge>
                @endif
                @if ($job['visa'] ?? false)
                    <x-ui.badge tone="subtle">SPONSORSHIP</x-ui.badge>
                @endif
            </div>

            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-ink">{{ $job['title'] }}</h1>
            <p class="text-sm text-muted">
                <span class="font-medium text-ink">{{ $job['company'] }}</span>
                <span class="mx-1.5">•</span>
                {{ $job['location'] }}
                <span class="mx-1.5">•</span>
                <span class="font-mono text-ink">{{ $job['salary'] }}</span>
            </p>
        </div>

        <div class="grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl border border-hairline bg-subtle/70 px-4 py-3">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">Hours</p>
                <p class="mt-1 text-sm font-medium text-ink">{{ $job['hours'] }}</p>
            </div>
            <div class="rounded-xl border border-hairline bg-subtle/70 px-4 py-3">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">Institute</p>
                <p class="mt-1 text-sm font-medium text-ink">{{ $job['institute'] }}</p>
            </div>
            <div class="rounded-xl border border-hairline bg-subtle/70 px-4 py-3">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">Eligibility</p>
                <p class="mt-1 text-sm font-medium text-ink">
                    @if (! $eligible)
                        Not eligible under current seal
                    @elseif ($canApply)
                        Legally eligible to apply
                    @else
                        Documents under review
                    @endif
                </p>
            </div>
        </div>

        <div class="space-y-2">
            <h2 class="text-sm font-semibold text-ink">{{ __('Role overview') }}</h2>
            <p class="text-sm text-ink/90 leading-relaxed">{{ $job['description'] ?? $job['summary'] }}</p>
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

        <div class="rounded-xl border border-hairline bg-subtle px-4 py-3 space-y-1.5 text-xs font-mono">
            <p class="text-ink font-semibold">ATTACHED AUTOMATICALLY ON APPLY</p>
            <p class="text-muted">1. Verified CV (Career Office stamped)</p>
            <p class="text-muted">2. Work-Right Attestation</p>
        </div>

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
                    <p class="rounded-lg border border-hairline bg-subtle px-4 py-2.5 text-xs text-muted">
                        {{ __('This role is locked for your current work-right status.') }}
                    </p>
                @elseif ($hasApplied)
                    <span class="inline-flex items-center rounded-lg border border-hairline bg-subtle px-4 py-2.5 text-xs font-mono text-ink">
                        {{ __('Application already submitted') }}
                    </span>
                @elseif ($canApply)
                    <button
                        type="button"
                        wire:click="apply"
                        class="inline-flex items-center justify-center rounded-lg bg-ink px-5 py-2.5 text-xs font-mono text-paper shadow-soft hover:bg-neutral-800 transition-all"
                        data-test="apply-job"
                    >
                        {{ __('Submit verified application') }} →
                    </button>
                @else
                    <p class="max-w-md rounded-lg border border-hairline bg-subtle px-4 py-2.5 text-xs text-ink leading-relaxed">
                        {{ \App\Support\Student\StudentCanApply::APPLY_BLOCKED_MESSAGE }}
                    </p>
                @endif
            </div>
        </div>
    </x-ui.card>
</div>
