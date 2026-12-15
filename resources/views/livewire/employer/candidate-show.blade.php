<style>
    .candidate-layout { display: grid; gap: 1.25rem; align-items: start; }
    @media (min-width: 720px) {
        .candidate-layout { grid-template-columns: minmax(0, 1.55fr) minmax(17rem, 0.9fr); }
    }
</style>

<div class="mx-auto w-full max-w-6xl">
    <div class="candidate-layout">
        <div class="min-w-0 space-y-4">
            <x-ui.card :padding="false" class="overflow-hidden">
                <div class="border-b border-hairline bg-subtle/60 px-5 py-3 sm:px-6">
                    <a href="{{ route('employer.candidates') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">← {{ __('Candidates') }}</a>
                </div>
                <div class="flex items-start gap-4 px-5 py-5 sm:px-6">
                    <div class="flex h-12 w-12 p-2 shrink-0 items-center justify-center rounded-lg bg-ink font-mono text-sm text-paper">
                        {{ $profile->user?->initials() }}
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $profile->user?->name }}</h1>
                            <x-ui.badge :tone="$hireLabel === __('Hired') ? 'ink' : 'subtle'">{{ $hireLabel }}</x-ui.badge>
                        </div>
                        <p class="mt-1.5 text-sm">
                            @if ($profile->institution)
                                <x-ui.entity-link :href="route('employer.institutes.show', $profile->institution)">{{ $profile->institution->name }}</x-ui.entity-link>
                            @else
                                <span class="text-muted">{{ __('Institution not set') }}</span>
                            @endif
                        </p>
                        <p class="mt-0.5 text-sm text-muted">
                            {{ $profile->program?->name ?? __('Programme not set') }}
                            <span class="opacity-40">·</span>
                            {{ $semesterLabel }}
                        </p>
                        <p class="mt-2 font-mono text-[11px] text-muted">{{ $profile->student_id ?: '—' }} · {{ $hoursLabel }}</p>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Studies') }}</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">{{ __('Programme') }}</dt>
                        <dd class="text-right text-ink">{{ $profile->program?->name ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">{{ __('Semester') }}</dt>
                        <dd class="text-right text-ink">{{ $semesterLabel }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">{{ __('Eligible hours') }}</dt>
                        <dd class="text-ink">{{ $hoursLabel }}</dd>
                    </div>
                </dl>
                <div class="mt-5 border-t border-hairline pt-4">
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Classes') }}</p>
                    @if ($classes !== [])
                        <ul class="mt-2 space-y-1.5">
                            @foreach ($classes as $line)
                                <li class="text-sm text-ink">{{ $line }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-2 text-sm text-muted">{{ $classesNote }}</p>
                    @endif
                    <p class="mt-2 text-xs text-muted">{{ __('Class rooms stay with the career office.') }}</p>
                </div>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Background') }}</h2>
                <div class="mt-4">
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Education') }}</p>
                    @if ($profile->educations->isEmpty())
                        <p class="mt-2 text-sm text-muted">{{ __('No education history added.') }}</p>
                    @else
                        <ul class="mt-2 space-y-2">
                            @foreach ($profile->educations as $education)
                                <li>
                                    <p class="text-sm text-ink">{{ $education->institution }}</p>
                                    <p class="text-xs text-muted">{{ $education->programme ?: __('Programme not listed') }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <div class="mt-4 border-t border-hairline pt-4">
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Experience') }}</p>
                    @if ($profile->has_no_job_experience)
                        <p class="mt-2 text-sm text-muted">{{ __('No work experience reported.') }}</p>
                    @elseif ($profile->experiences->isNotEmpty())
                        <ul class="mt-2 space-y-1.5">
                            @foreach ($profile->experiences as $experience)
                                <li class="text-sm">
                                    <span class="text-ink">{{ $experience->title }}</span>
                                    <span class="text-muted"> · {{ $experience->employer_name }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-2 text-sm text-muted">{{ __('No experience listed.') }}</p>
                    @endif
                    @if ($profile->skills->isNotEmpty())
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @foreach ($profile->skills as $skill)
                                <span class="rounded-md border border-hairline bg-subtle px-2 py-1 font-mono text-[11px] text-ink">{{ $skill->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="mt-4 border-t border-hairline pt-4">
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Files') }}</p>
                    <ul class="mt-2 space-y-1 text-sm">
                        @foreach ($files as $file)
                            <li>
                                @if ($file['url'])
                                    <a href="{{ $file['url'] }}" class="text-ink underline underline-offset-4">{{ $file['label'] }}</a>
                                @else
                                    <span class="text-muted">{{ $file['label'] }} · {{ __('Not uploaded') }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Contact') }}</h2>
                @if ($revealContact)
                    <p class="mt-2 text-xs text-muted">{{ __('Shown because this student is hired by your company. Identity numbers stay hidden.') }}</p>
                    <dl class="mt-4 space-y-3 text-sm">
                        @foreach ([
                            __('Email') => $profile->user?->email,
                            __('Phone') => $profile->phone,
                            __('Secondary phone') => $profile->secondary_phone,
                            __('Address') => $profile->house_address,
                            __('Emergency contact') => trim(($profile->emergency_contact_name ?: '').($profile->emergency_contact_phone ? ' · '.$profile->emergency_contact_phone : '')),
                        ] as $label => $value)
                            <div class="flex justify-between gap-4">
                                <dt class="text-muted">{{ $label }}</dt>
                                <dd class="max-w-[65%] text-right text-ink">{{ filled($value) ? $value : '—' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ __('Email, phone, and address stay hidden until you hire this student.') }}</p>
                @endif
            </x-ui.card>
        </div>

        <aside class="min-w-0" style="position: sticky; top: 1.25rem;">
            <x-ui.card>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold text-ink">{{ __('Applications') }}</h2>
                    <x-ui.badge tone="subtle">{{ count($applications) }}</x-ui.badge>
                </div>
                <p class="mt-1.5 text-xs text-muted">{{ __('Roles this student applied for at your company.') }}</p>

                @if ($applications === [])
                    <p class="mt-4 text-sm text-muted">{{ __('No applications to your company.') }}</p>
                @else
                    <ul class="mt-4 space-y-3">
                        @foreach ($applications as $application)
                            <li class="rounded-xl border border-hairline px-3.5 py-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        @if ($application['url'])
                                            <a href="{{ $application['url'] }}" wire:navigate class="text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $application['title'] }}</a>
                                        @else
                                            <p class="text-sm font-medium text-ink">{{ $application['title'] }}</p>
                                        @endif
                                        @if ($application['facts'] !== '')
                                            <p class="mt-0.5 text-xs text-muted">{{ $application['facts'] }}</p>
                                        @endif
                                    </div>
                                    <x-ui.badge tone="subtle">{{ $application['status'] }}</x-ui.badge>
                                </div>
                                <p class="mt-2 font-mono text-[11px] text-muted">{{ $application['applied_at'] }}</p>
                                @if ($application['starts_on'])
                                    <p class="mt-0.5 text-xs text-muted">{{ $application['starts_on'] }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-ui.card>
        </aside>
    </div>
</div>
