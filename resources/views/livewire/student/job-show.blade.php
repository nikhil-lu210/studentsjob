@php
    $eligible = (bool) $job->is_student_eligible;
    $responsibilities = $job->responsibilities ?? [];
    $requirements = $job->requirements ?? [];
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <x-student.documents-apply-gate :profile="$studentProfile ?? null" />

    @if ($job->isFilled())
        <x-job.filled-notice :listing="$job" />
    @endif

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
        <div class="flex flex-col gap-4 border-b border-hairline pb-5 lg:flex-row lg:items-start lg:justify-between">
            <div class="min-w-0 flex-1 space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge :tone="$job->sponsorship_offered ? 'ink' : 'subtle'">{{ strtoupper($job->roleKindLabel()) }}</x-ui.badge>
                    @if (! $eligible)
                        <x-ui.badge tone="subtle">🔒 LOCKED</x-ui.badge>
                    @endif
                    @if ($job->sponsorship_offered)
                        <x-ui.badge tone="subtle">SPONSORSHIP</x-ui.badge>
                    @endif
                    @if ($existingApplication)
                        <x-ui.badge tone="ink">{{ __('Already applied') }} · {{ $existingApplication->status->label() }}</x-ui.badge>
                    @else
                        <x-ui.badge tone="subtle">{{ __('Not applied') }}</x-ui.badge>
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

            <div class="w-full min-w-0 max-w-sm shrink-0">
                @if ($existingApplication)
                    @php $pipeline = $existingApplication->pipeline(); @endphp
                    <div class="space-y-2 rounded-xl border border-hairline bg-subtle px-4 py-3 text-sm">
                        <p class="font-medium text-ink">{{ $pipeline['now'] }}</p>
                        @if ($job->isFilled() && $existingApplication->status !== \App\Enums\ApplicationStatus::Accepted && $existingApplication->status !== \App\Enums\ApplicationStatus::Offered)
                            <p class="text-xs leading-relaxed text-ink">{{ __('The employer cannot hire anyone else unless a place opens. Your application stays as it is.') }}</p>
                        @else
                            <p class="text-xs leading-relaxed text-muted">{{ $pipeline['next'] }}</p>
                        @endif
                        @if ($existingApplication->status === \App\Enums\ApplicationStatus::Offered && $job->isFilled())
                            <p class="text-xs leading-relaxed text-ink">{{ __('You cannot accept this offer. Every place is already taken. You can decline it.') }}</p>
                            <button type="button" wire:click="decline({{ $existingApplication->id }})" class="px-4 py-2.5 text-xs font-mono border border-hairline bg-paper rounded-xl">{{ __('Decline offer') }}</button>
                        @elseif ($existingApplication->status === \App\Enums\ApplicationStatus::Offered)
                            <div class="flex flex-wrap gap-2 pt-1">
                                <button type="button" wire:click="accept({{ $existingApplication->id }})" class="px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Accept offer') }}</button>
                                <button type="button" wire:click="decline({{ $existingApplication->id }})" class="px-4 py-2.5 text-xs font-mono border border-hairline bg-paper rounded-xl">{{ __('Decline offer') }}</button>
                            </div>
                            @error('application')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        @endif
                        @if ($existingApplication->status->allowsWithdraw())
                            <button type="button" wire:click="withdraw({{ $existingApplication->id }})" class="inline-flex font-mono text-[11px] text-ink underline underline-offset-4">{{ __('Withdraw application') }}</button>
                        @endif
                        @if ($existingApplication->status === \App\Enums\ApplicationStatus::Accepted)
                            @if ($leaving)
                                <div class="space-y-2 pt-1">
                                    <x-form.label>{{ __('Why are you leaving?') }}</x-form.label>
                                    <x-form.textarea wire:model="leaveReason" rows="2" />
                                    <x-form.error name="leaveReason" />
                                    <div class="flex flex-wrap gap-2">
                                        <x-form.button type="button" variant="danger" wire:click="leave({{ $existingApplication->id }})">{{ __('Leave this job') }}</x-form.button>
                                        <x-form.button type="button" variant="secondary" wire:click="cancelLeaving">{{ __('Cancel') }}</x-form.button>
                                    </div>
                                </div>
                            @else
                                <x-form.button type="button" variant="danger" wire:click="startLeaving">{{ __('Leave this job') }}</x-form.button>
                            @endif
                        @endif
                        <div class="flex flex-wrap gap-3 pt-1">
                            <button type="button" wire:click="$set('progressOpen', true)" class="inline-flex font-mono text-[11px] text-ink underline underline-offset-4">{{ __('View the full progress') }}</button>
                            <a href="{{ route('student.applications') }}" wire:navigate class="inline-flex font-mono text-[11px] text-ink underline underline-offset-4">{{ __('My applications') }}</a>
                        </div>
                    </div>
                @elseif ($job->isFilled())
                    <p class="rounded-lg border border-hairline bg-subtle px-4 py-2.5 text-xs text-ink leading-relaxed">
                        {{ __('You cannot apply. This role has already hired the number of people it asked for.') }}
                    </p>
                @elseif (! $eligible)
                    <p class="rounded-lg border border-hairline bg-subtle px-4 py-2.5 text-xs text-ink leading-relaxed">
                        {{ __('This role isn’t open for student applications right now.') }}
                    </p>
                @elseif ($compliance instanceof \App\Support\Compliance\ComplianceResult && ! $compliance->allowsApply())
                    <p class="rounded-lg border border-red-200 bg-red-50/70 px-4 py-2.5 text-xs text-ink leading-relaxed">
                        {{ $compliance->primaryReason() }}
                    </p>
                @elseif (! $canApply)
                    <p class="rounded-lg border border-hairline bg-subtle px-4 py-2.5 text-xs text-ink leading-relaxed">
                        {{ \App\Support\Student\StudentCanApply::APPLY_BLOCKED_MESSAGE }}
                    </p>
                @else
                    <div class="space-y-2">
                        <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Note to the employer') }} <span class="normal-case tracking-normal">{{ __('(optional)') }}</span></label>
                        <textarea wire:model="note" rows="3" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg" data-test="apply-note" placeholder="{{ __('Add a note if you want. Your verified profile is sent either way.') }}"></textarea>
                        @error('note') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                        @error('application') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                        <button
                            type="button"
                            wire:click="apply"
                            data-test="apply-job"
                            class="px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl"
                        >
                            {{ __('Apply') }}
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-hairline bg-subtle/70 px-4 py-3">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">Hours a week</p>
                <p class="mt-1 text-sm font-medium text-ink">{{ $job->scheduled_hours_per_week }}</p>
            </div>
            <div class="rounded-xl border border-hairline bg-subtle/70 px-4 py-3">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Places left') }}</p>
                <p class="mt-1 text-sm font-medium text-ink">{{ $job->placesRemaining() }}</p>
            </div>
            <div class="rounded-xl border border-hairline bg-subtle/70 px-4 py-3">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">Sector</p>
                <p class="mt-1 text-sm font-medium text-ink">{{ $job->sector?->name }}</p>
            </div>
            <div class="rounded-xl border border-hairline bg-subtle/70 px-4 py-3">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">Work times</p>
                <p class="mt-1 text-sm font-medium text-ink">
                    @if (is_array($job->work_days) && count($job->work_days) && filled($job->work_starts_at) && filled($job->work_ends_at))
                        {{ strtoupper(implode(', ', $job->work_days)) }} · {{ $job->work_starts_at }}–{{ $job->work_ends_at }}
                    @else
                        {{ __('Work times not stated') }}
                    @endif
                </p>
            </div>
        </div>

        @if ($compliance instanceof \App\Support\Compliance\ComplianceResult)
            <div @class([
                'rounded-xl border px-4 py-3 space-y-2',
                'border-hairline bg-subtle/70' => $compliance->outcome === \App\Enums\ComplianceOutcome::Pass,
                'border-amber-200 bg-amber-50/80' => $compliance->outcome === \App\Enums\ComplianceOutcome::Warn,
                'border-red-200 bg-red-50/70' => $compliance->outcome === \App\Enums\ComplianceOutcome::Block,
            ])>
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Compliance check') }}</p>
                <p class="text-sm font-medium text-ink">{{ $compliance->outcome->label() }} — {{ $compliance->primaryReason() }}</p>
                @foreach ($compliance->reasons as $reason)
                    @continue($reason === $compliance->primaryReason())
                    <p class="text-xs text-ink/90">{{ $reason }}</p>
                @endforeach
                @foreach ($compliance->notes as $note)
                    <p class="text-xs text-muted">{{ $note }}</p>
                @endforeach
                @if ($compliance->unverifiedRuleLabels !== [] && $compliance->outcome !== \App\Enums\ComplianceOutcome::Block)
                    <p class="text-[11px] text-muted">{{ __('Some rules are not verified.') }}</p>
                @endif
                @if ($compliance->ruleSet)
                    <p class="font-mono text-[10px] text-muted">{{ __('Rule set') }}: {{ $compliance->ruleSet->version }}</p>
                @endif
                <p class="text-[11px] text-muted leading-relaxed">
                    {{ __('This check is a research prototype’s reading of the rules, not legal advice. Your timetable and outside hours are self-declared.') }}
                </p>
            </div>
        @endif

        <x-job.skills-list :listing="$job" />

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

        <div class="border-t border-hairline pt-5 space-y-3">
            @if ($alreadyReported)
                <p class="text-xs text-muted font-mono">{{ __('You already reported this listing.') }}</p>
            @elseif ($reportOpen)
                <div class="space-y-2">
                    <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Why are you reporting this listing?') }}</label>
                    <textarea wire:model="reportReason" rows="3" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg"></textarea>
                    @error('reason') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    <div class="flex flex-wrap gap-2">
                        <button type="button" wire:click="submitReport" class="px-3.5 py-2 text-xs font-mono bg-ink text-paper rounded-lg">{{ __('Submit report') }}</button>
                        <button type="button" wire:click="$set('reportOpen', false)" class="px-3.5 py-2 text-xs font-mono border border-hairline rounded-lg">{{ __('Cancel') }}</button>
                    </div>
                </div>
            @else
                <button type="button" wire:click="$set('reportOpen', true)" class="text-xs font-mono text-muted underline underline-offset-4">
                    {{ __('Report this listing') }}
                </button>
            @endif
        </div>
    </x-ui.card>

    @if ($existingApplication)
        <x-portal.modal wire:model="progressOpen" :title="__('Application progress')" maxWidth="max-w-xl">
            <div class="space-y-4">
                <p class="text-xs text-muted">{{ __('Applied :when', ['when' => $existingApplication->created_at?->timezone(config('app.business_timezone'))->format('j M Y, H:i')]) }}</p>
                <x-student.application-pipeline :application="$existingApplication" />
                @if ($existingApplication->internship_awaiting_confirmation)
                    <p class="text-xs text-amber-950 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">{{ __('Accepted — awaiting Career Office confirmation before hours count.') }}</p>
                @endif
                @if ($existingApplication->rejection_reason)
                    <p class="text-xs text-ink/90">{{ $existingApplication->rejection_reason }}</p>
                @endif
            </div>
        </x-portal.modal>
    @endif
</div>
