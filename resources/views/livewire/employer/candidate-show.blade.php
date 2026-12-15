<div class="mx-auto w-full max-w-5xl space-y-5">
    <div>
        <a href="{{ route('employer.candidates') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('Candidates') }}</a>
        <div class="mt-3 flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-ink font-mono text-sm text-paper">
                {{ $profile->user?->initials() }}
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $profile->user?->name }}</h1>
                    <x-ui.badge :tone="$hireLabel === __('Hired') ? 'ink' : 'subtle'">{{ $hireLabel }}</x-ui.badge>
                </div>
                <p class="mt-1 text-sm text-ink">
                    @if ($profile->institution)
                        <x-ui.entity-link :href="route('employer.institutes.show', $profile->institution)">{{ $profile->institution->name }}</x-ui.entity-link>
                    @else
                        {{ __('Institution not set') }}
                    @endif
                </p>
                <p class="mt-0.5 text-sm text-muted">
                    {{ $profile->program?->name ?? __('Programme not set') }}
                    <span class="opacity-40">·</span>
                    {{ $semesterLabel }}
                </p>
                <p class="mt-1 font-mono text-[11px] text-muted">{{ $profile->student_id ?: '—' }} · {{ $hoursLabel }}</p>
            </div>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card">
            <h2 class="text-sm font-semibold text-ink">{{ __('Studies') }}</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-3">
                    <dt class="text-muted">{{ __('Programme') }}</dt>
                    <dd class="text-right text-ink">{{ $profile->program?->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-muted">{{ __('Semester') }}</dt>
                    <dd class="text-right text-ink">{{ $semesterLabel }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-muted">{{ __('Eligible hours') }}</dt>
                    <dd class="text-ink">{{ $hoursLabel }}</dd>
                </div>
            </dl>
            <div class="mt-5 border-t border-hairline pt-4">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Classes') }}</p>
                @if ($classes !== [])
                    <ul class="mt-2 space-y-1">
                        @foreach ($classes as $line)
                            <li class="text-sm text-ink">{{ $line }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-2 text-sm text-muted">{{ $classesNote }}</p>
                @endif
                <p class="mt-2 text-xs text-muted">{{ __('Class rooms stay with the career office.') }}</p>
            </div>
        </section>

        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card">
            <h2 class="text-sm font-semibold text-ink">{{ __('With your company') }}</h2>
            @if ($hireDetail)
                <p class="mt-3 text-sm text-ink">
                    @if ($hireDetail['url'])
                        <x-ui.entity-link :href="$hireDetail['url']">{{ $hireDetail['title'] }}</x-ui.entity-link>
                    @else
                        {{ $hireDetail['title'] }}
                    @endif
                    @if ($hireDetail['when'])
                        <span class="mt-0.5 block text-xs text-muted">
                            {{ $hireDetail['started'] ? __('Joined :date', ['date' => $hireDetail['when']]) : __('Starts :date', ['date' => $hireDetail['when']]) }}
                        </span>
                    @endif
                </p>
            @else
                <p class="mt-3 text-sm text-muted">{{ __('Not hired by your company.') }}</p>
            @endif

            <ul class="mt-4 divide-y divide-hairline">
                @forelse ($applications as $application)
                    <li class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            @if ($application['url'])
                                <a href="{{ $application['url'] }}" wire:navigate class="block truncate text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $application['title'] }}</a>
                            @else
                                <p class="truncate text-sm font-medium text-ink">{{ $application['title'] }}</p>
                            @endif
                            <p class="mt-0.5 font-mono text-[11px] text-muted">{{ $application['applied_at'] }}</p>
                        </div>
                        <x-ui.badge tone="subtle">{{ $application['status'] }}</x-ui.badge>
                    </li>
                @empty
                    <li class="py-3 text-sm text-muted">{{ __('No applications to your company.') }}</li>
                @endforelse
            </ul>
        </section>

        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card">
            <h2 class="text-sm font-semibold text-ink">{{ __('Background') }}</h2>
            <div class="mt-4">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Education') }}</p>
                @if ($profile->educations->isEmpty())
                    <p class="mt-2 text-sm text-muted">{{ __('No education history added.') }}</p>
                @else
                    <ul class="mt-2 divide-y divide-hairline">
                        @foreach ($profile->educations as $education)
                            <li class="py-3 first:pt-1">
                                <p class="text-sm font-medium text-ink">{{ $education->institution }}</p>
                                <p class="mt-0.5 text-xs text-muted">{{ $education->programme ?: __('Programme not listed') }}</p>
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
                            <li class="text-sm text-ink">
                                <span class="font-medium">{{ $experience->title }}</span>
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
                <ul class="mt-2 space-y-1">
                    @foreach ($files as $file)
                        <li class="text-sm">
                            @if ($file['url'])
                                <a href="{{ $file['url'] }}" class="text-ink underline underline-offset-4">{{ $file['label'] }}</a>
                            @else
                                <span class="text-muted">{{ $file['label'] }} · {{ __('Not uploaded') }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card">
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
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">{{ $label }}</dt>
                            <dd class="max-w-[65%] text-right text-ink">{{ filled($value) ? $value : '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            @else
                <p class="mt-3 text-sm leading-relaxed text-muted">{{ __('Email, phone, and address stay hidden until you hire this student.') }}</p>
            @endif
        </section>
    </div>
</div>
