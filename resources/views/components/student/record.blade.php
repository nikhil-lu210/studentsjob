@props([
    'profile',
    'portal',
    'tab',
    'backUrl',
    'backLabel',
    'needsResidence' => false,
    'residenceLabel' => null,
    'resolution',
    'routine' => null,
    'slotsByDay',
    'routineCounts',
    'routineDays',
    'routineDay' => 'all',
    'totalRoutineSlots' => 0,
    'applications',
    'canUpload' => false,
])

@php
    use Illuminate\Support\Str;

    $statusLabel = match ($profile->student_status?->value) {
        'cypriot' => __('Cypriot'),
        'eu' => __('EU / EEA'),
        'third_country' => __('Third country'),
        default => '—',
    };
    $contactLabel = match ($profile->preferred_contact_method) {
        'phone' => __('Phone'),
        'whatsapp' => __('WhatsApp'),
        'email' => __('Email'),
        default => '—',
    };
    $isAlumni = $profile->user?->hasRole('alumni') || ($resolution['reason'] ?? null) === 'after_program_end';
    $semesterLabel = match (true) {
        $isAlumni => __('Alumni'),
        (bool) ($resolution['semester_number'] ?? null) && ($resolution['is_last_no_classes'] ?? false) => __('Semester :n · Thesis', ['n' => $resolution['semester_number']]),
        (bool) ($resolution['semester_number'] ?? null) => __('Semester :n', ['n' => $resolution['semester_number']]),
        ($resolution['reason'] ?? null) === 'summer_break' => __('Break'),
        default => __('Semester not set'),
    };
    $programme = trim(($profile->degreeType?->name ? $profile->degreeType->name.' · ' : '').($profile->program?->name ?? ''));
    $windowLabel = null;
    if (! empty($resolution['window']['starts_on']) && ! empty($resolution['window']['ends_on'])) {
        $windowLabel = \Carbon\Carbon::parse($resolution['window']['starts_on'])->format('M j')
            .' – '
            .\Carbon\Carbon::parse($resolution['window']['ends_on'])->format('M j, Y');
    } elseif ($routine) {
        $windowLabel = $routine->window_starts_on?->format('M j')
            .' – '
            .$routine->window_ends_on?->format('M j, Y');
    }
    $dayNames = [
        'Mon' => __('Monday'),
        'Tue' => __('Tuesday'),
        'Wed' => __('Wednesday'),
        'Thu' => __('Thursday'),
        'Fri' => __('Friday'),
        'Sat' => __('Saturday'),
        'Sun' => __('Sunday'),
    ];
    $visibleRoutineDays = $routineDay === 'all' ? $routineDays : [$routineDay];
    $files = [
        ['label' => __('CV'), 'hint' => __('No CV uploaded yet.'), 'column' => 'cv_path', 'kind' => 'cv', 'model' => 'cv_upload'],
        ['label' => __('Certificates'), 'hint' => __('Degree or award certificates.'), 'column' => 'certificate_path', 'kind' => 'certificate', 'model' => 'certificate_upload'],
        ['label' => __('Transcripts'), 'hint' => __('Official academic transcript.'), 'column' => 'transcript_path', 'kind' => 'transcript', 'model' => 'transcript_upload'],
        ['label' => __('Passport / ID scan'), 'hint' => __('Identity document scan.'), 'column' => 'passport_document_path', 'kind' => 'passport', 'model' => 'passport_upload'],
    ];
    if ($needsResidence || filled($profile->residence_document_path) || filled($profile->residence_doc_no)) {
        $files[] = ['label' => $residenceLabel ?: __('Residence document'), 'hint' => __('Residence document scan.'), 'column' => 'residence_document_path', 'kind' => 'residence', 'model' => 'residence_upload'];
    }
    $tabs = [
        'personal' => __('Personal information'),
        'academic' => __('Academic information'),
        'applications' => __('Applications'),
        'documents' => __('Documents'),
    ];
@endphp

<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ $backUrl }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ $backLabel }}</a>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $profile->user?->name ?: '—' }}</h1>
                <x-ui.badge tone="subtle">{{ $isAlumni ? __('Alumni') : __('Student') }}</x-ui.badge>
                <x-ui.badge :tone="$profile->documents_status?->value === 'approved' ? 'ink' : 'subtle'">{{ ucfirst((string) ($profile->documents_status?->value ?? 'pending')) }}</x-ui.badge>
                @if ($profile->user?->banned_at)
                    <x-ui.badge tone="subtle">{{ __('Banned') }}</x-ui.badge>
                @endif
            </div>
            <p class="mt-1.5 text-sm text-ink">
                @if ($portal === 'admin' && $profile->institution)
                    <x-ui.entity-link :href="route('admin.institutes.show', $profile->institution)">{{ $profile->institution->name }}</x-ui.entity-link>
                @else
                    {{ $profile->institution?->name ?: '—' }}
                @endif
            </p>
            <p class="mt-1 text-sm text-ink">{{ $programme !== '' ? $programme : __('Programme not set') }}</p>
            <p class="mt-1 text-sm text-muted">{{ $semesterLabel }}</p>
            @php
                $currentJobs = $applications->filter(fn ($application) => $application->status === \App\Enums\ApplicationStatus::Accepted);
            @endphp
            <div class="mt-3 rounded-2xl border border-hairline bg-paper px-4 py-3">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Currently working') }}</p>
                @if ($currentJobs->isEmpty())
                    <p class="mt-1 text-sm text-muted">{{ __('Not working in a current role.') }}</p>
                @else
                    <ul class="mt-2 space-y-2">
                        @foreach ($currentJobs as $current)
                            @php
                                $currentListing = $current->jobListing;
                                $currentHash = $currentListing ? app(\App\Support\Jobs\JobIdEncoder::class)->encode($currentListing->id) : null;
                                $currentJobUrl = $currentHash === null ? null : ($portal === 'admin' ? route('admin.jobs.show', $currentHash) : route('institute.vacancies.show', $currentHash));
                                $currentEmployer = $currentListing?->employer;
                                $currentEmployerName = $currentListing?->company_name ?: $currentEmployer?->company_name;
                                $currentEmployerUrl = $currentEmployer
                                    ? ($portal === 'admin' ? route('admin.employers.show', $currentEmployer) : route('institute.employers.show', $currentEmployer))
                                    : null;
                            @endphp
                            <li class="text-sm text-ink">
                                @if ($currentJobUrl)
                                    <x-ui.entity-link :href="$currentJobUrl" class="font-medium">{{ $currentListing->title }}</x-ui.entity-link>
                                @else
                                    <span class="font-medium">{{ $currentListing?->title ?: __('Job') }}</span>
                                @endif
                                <span class="text-muted"> · </span>
                                @if ($currentEmployerUrl)
                                    <x-ui.entity-link :href="$currentEmployerUrl">{{ $currentEmployerName }}</x-ui.entity-link>
                                @else
                                    <span>{{ $currentEmployerName ?: '—' }}</span>
                                @endif
                                <span class="text-muted"> · {{ __(':hours hrs/wk', ['hours' => $current->hoursTowardCap()]) }}</span>
                                @if ($current->offer_starts_on)
                                    <span class="text-muted"> · {{ __('Started :date', ['date' => $current->offer_starts_on->format('d M Y')]) }}</span>
                                @endif
                                @if ($current->internship_awaiting_confirmation)
                                    <span class="text-muted"> · {{ __('Awaiting Career Office confirmation') }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    </div>

    @isset($editor)
        {{ $editor }}
    @endisset

    @if ($profile->documents_status?->value === 'rejected' && filled($profile->documents_rejection_reason))
        <div class="rounded-2xl border border-hairline bg-paper px-5 py-3 shadow-card sm:px-6">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Rejection reason') }}</p>
            <p class="mt-1 text-sm text-ink">{{ $profile->documents_rejection_reason }}</p>
        </div>
    @endif

    <div class="flex flex-wrap gap-1 border-b border-hairline">
        @foreach ($tabs as $key => $label)
            <button
                type="button"
                wire:click="showTab('{{ $key }}')"
                @class([
                    '-mb-px border-b-2 px-3 py-2 text-sm transition-colors',
                    'border-ink font-medium text-ink' => $tab === $key,
                    'border-transparent text-muted hover:text-ink' => $tab !== $key,
                ])
            >{{ $label }}@if ($key === 'applications') <span class="font-mono text-xs text-muted">{{ $applications->count() }}</span>@endif</button>
        @endforeach
    </div>

    @if ($tab === 'personal')
        <div class="grid gap-4 lg:grid-cols-2">
            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Contact') }}</h2>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Email') }}</dt>
                        <dd class="mt-1 text-sm text-ink">
                            @if ($profile->user?->email)
                                <a href="mailto:{{ $profile->user->email }}" class="underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $profile->user->email }}</a>
                            @else
                                —
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Student ID') }}</dt>
                        <dd class="mt-1 font-mono text-sm text-ink">{{ $profile->student_id ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Residency') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $statusLabel }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Phone') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $profile->phone ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Secondary phone') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $profile->secondary_phone ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Preferred contact') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $contactLabel }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Joined') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $profile->created_at?->timezone(config('app.business_timezone'))->format('d M Y') ?? '—' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Address') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $profile->house_address ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Emergency contact') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $profile->emergency_contact_name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Emergency phone') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $profile->emergency_contact_phone ?: '—' }}</dd>
                    </div>
                </dl>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Experience & skills') }}</h2>
                <div class="mt-4">
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Experience') }}</p>
                    @if ($profile->has_no_job_experience)
                        <p class="mt-1 text-sm text-muted">{{ __('No job experience.') }}</p>
                    @elseif ($profile->experiences->isEmpty())
                        <p class="mt-1 text-sm text-muted">{{ __('No experience listed.') }}</p>
                    @else
                        <ul class="mt-2 space-y-2">
                            @foreach ($profile->experiences as $experience)
                                <li>
                                    <p class="text-sm text-ink">{{ $experience->title ?: '—' }}</p>
                                    <p class="text-xs text-muted">{{ $experience->employer_name ?: '—' }}{{ $experience->is_current ? ' · '.__('Current') : '' }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <div class="mt-4 border-t border-hairline pt-4">
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Skills') }}</p>
                    @if ($profile->skills->isEmpty())
                        <p class="mt-1 text-sm text-muted">{{ __('No skills listed.') }}</p>
                    @else
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach ($profile->skills as $skill)
                                <x-ui.badge tone="subtle">{{ $skill->name ?: $skill->skill?->name }}</x-ui.badge>
                            @endforeach
                        </div>
                    @endif
                </div>
            </x-ui.card>
        </div>

        <section class="overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card">
            <div class="border-b border-hairline px-5 py-4 sm:px-6">
                <h2 class="text-base font-semibold tracking-tight text-ink">{{ __('Work availability') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('Times this student says they can work. Only the student and appropriate staff can see this.') }}</p>
            </div>
            @php
                $availability = $profile->availabilityPeriods
                    ->sortBy(fn ($period) => array_search($period->day, ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'], true).$period->starts_at)
                    ->values();
                $dayLabels = ['mon' => 'Monday', 'tue' => 'Tuesday', 'wed' => 'Wednesday', 'thu' => 'Thursday', 'fri' => 'Friday', 'sat' => 'Saturday', 'sun' => 'Sunday'];
            @endphp
            @if ($availability->isEmpty())
                <p class="px-5 py-4 text-sm text-muted sm:px-6">{{ __('No availability periods saved.') }}</p>
            @else
                <ul class="divide-y divide-hairline">
                    @foreach ($availability as $period)
                        <li class="flex items-center justify-between gap-3 px-5 py-3 text-sm text-ink sm:px-6">
                            <span>{{ __($dayLabels[$period->day] ?? $period->day) }}</span>
                            <span class="font-mono text-xs">{{ $period->starts_at }}–{{ $period->ends_at }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @elseif ($tab === 'academic')
        <div class="grid gap-4 lg:grid-cols-2">
            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Programme') }}</h2>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Institute') }}</dt>
                        <dd class="mt-1 text-sm text-ink">
                            @if ($portal === 'admin' && $profile->institution)
                                <x-ui.entity-link :href="route('admin.institutes.show', $profile->institution)">{{ $profile->institution->name }}</x-ui.entity-link>
                            @else
                                {{ $profile->institution?->name ?: '—' }}
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Degree') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $profile->degreeType?->name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Programme') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $profile->program?->name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Semester') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $semesterLabel }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Academic session') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $profile->academicSession?->name ?: '—' }}{{ $profile->start_year ? ' '.$profile->start_year : '' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Intake') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $profile->intake_season?->label() ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Weekly hours') }}</dt>
                        <dd class="mt-1 text-sm text-ink">
                            @if ($isAlumni)
                                {{ __('Open for work') }}
                            @elseif ($resolution['is_last_no_classes'] ?? false)
                                {{ __('Open for work') }}
                            @else
                                {{ $profile->max_weekly_hours ?? '—' }} {{ __('hrs / week') }}
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('First semester') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $profile->is_first_semester ? __('Yes') : __('No') }}</dd>
                    </div>
                </dl>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Education') }}</h2>
                @if ($profile->educations->isEmpty())
                    <p class="mt-4 text-sm text-muted">{{ __('No education listed.') }}</p>
                @else
                    <ul class="mt-4 divide-y divide-hairline">
                        @foreach ($profile->educations as $education)
                            <li class="py-3 first:pt-0 last:pb-0">
                                <p class="text-sm text-ink">{{ $education->programme ?: $education->field_of_study ?: '—' }}</p>
                                <p class="text-xs text-muted">{{ $education->institution ?: '—' }}{{ $education->level ? ' · '.$education->level : '' }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-ui.card>
        </div>

        <section class="overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card">
            <div class="flex flex-col gap-3 border-b border-hairline px-5 py-4 sm:flex-row sm:items-end sm:justify-between sm:px-6">
                <div>
                    <h2 class="text-base font-semibold tracking-tight text-ink">{{ __('Class routine') }}</h2>
                    <p class="mt-1 text-sm text-muted">
                        @if ($routine && $totalRoutineSlots > 0)
                            {{ __('Published timetable for this student’s current teaching semester.') }}
                            @if ($windowLabel)
                                <span class="text-ink">{{ $windowLabel }}</span>
                            @endif
                        @elseif ($resolution['is_teaching'] ?? false)
                            {{ __('No published routine matches this student’s program and semester yet.') }}
                        @elseif ($isAlumni)
                            {{ __('This student has finished the programme and is now an alumnus. There is no class routine.') }}
                        @elseif ($resolution['is_last_no_classes'] ?? false)
                            {{ __('Thesis semester. There are no classes, so internships and hiring positions are open.') }}
                        @elseif (($resolution['reason'] ?? null) === 'summer_break')
                            {{ __('Currently in a break / non-teaching period.') }}
                        @else
                            {{ __('Class routine is not available for this student right now.') }}
                        @endif
                    </p>
                </div>
                @if ($totalRoutineSlots > 0)
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-subtle px-2.5 py-1 font-mono text-[11px] text-muted">{{ $totalRoutineSlots }} {{ __('classes') }}</span>
                        <span class="rounded-full bg-subtle px-2.5 py-1 font-mono text-[11px] text-muted">{{ $semesterLabel }}</span>
                    </div>
                @endif
            </div>

            @if ($totalRoutineSlots > 0)
                <div class="flex gap-1 overflow-x-auto border-b border-hairline px-4 py-3 sm:px-6">
                    <button type="button" wire:click="setRoutineDay('all')" @class(['shrink-0 rounded-full px-3 py-1.5 font-mono text-[11px] transition-colors', 'bg-ink text-paper' => $routineDay === 'all', 'bg-subtle text-muted hover:text-ink' => $routineDay !== 'all'])>{{ __('Week') }}</button>
                    @foreach ($routineDays as $day)
                        @continue($routineCounts[$day] === 0 && $routineDay !== $day)
                        <button type="button" wire:click="setRoutineDay('{{ $day }}')" @class(['shrink-0 rounded-full px-3 py-1.5 font-mono text-[11px] transition-colors', 'bg-ink text-paper' => $routineDay === $day, 'bg-subtle text-muted hover:text-ink' => $routineDay !== $day])>
                            {{ __($day) }}
                            <span class="tabular-nums opacity-70">({{ $routineCounts[$day] }})</span>
                        </button>
                    @endforeach
                </div>
                <div @class(['grid gap-3 p-4 sm:p-6', 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4' => $routineDay === 'all', 'grid-cols-1 md:grid-cols-2' => $routineDay !== 'all'])>
                    @foreach ($visibleRoutineDays as $day)
                        @continue($routineDay === 'all' && $routineCounts[$day] === 0)
                        <div wire:key="student-routine-{{ $day }}" class="flex flex-col overflow-hidden rounded-xl border border-hairline bg-subtle/20">
                            <div class="flex items-center justify-between border-b border-hairline bg-subtle/60 px-3.5 py-2.5">
                                <div>
                                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __($day) }}</p>
                                    <p class="text-sm font-semibold text-ink">{{ $dayNames[$day] }}</p>
                                </div>
                                <span class="rounded-full bg-paper px-2 py-0.5 font-mono text-[10px] tabular-nums text-muted">{{ $routineCounts[$day] }}</span>
                            </div>
                            <ul class="flex-1 space-y-2 p-3">
                                @forelse ($slotsByDay[$day] as $slot)
                                    <li class="rounded-lg border border-hairline bg-paper px-3 py-2.5">
                                        <p class="font-mono text-[11px] font-medium tabular-nums text-ink">
                                            {{ Str::substr((string) $slot->start_time, 0, 5) }}
                                            <span class="text-muted">–</span>
                                            {{ Str::substr((string) $slot->end_time, 0, 5) }}
                                        </p>
                                        <p class="mt-1 text-sm font-medium leading-snug text-ink">{{ $slot->displayTitle() }}</p>
                                        @if ($slot->subject_code || $slot->location)
                                            <p class="mt-1 font-mono text-[10px] text-muted">
                                                @if ($slot->subject_code){{ $slot->subject_code }}@endif
                                                @if ($slot->subject_code && $slot->location) · @endif
                                                @if ($slot->location){{ $slot->location }}@endif
                                            </p>
                                        @endif
                                    </li>
                                @empty
                                    <li class="py-6 text-center text-sm text-muted">{{ __('No classes') }}</li>
                                @endforelse
                            </ul>
                        </div>
                    @endforeach
                </div>
            @elseif (($resolution['is_teaching'] ?? false) && $portal === 'institute')
                <div class="px-5 py-4 sm:px-6">
                    <a href="{{ route('institute.academic.class-routine') }}" wire:navigate class="inline-flex rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] hover:border-ink">{{ __('Open class routines →') }}</a>
                </div>
            @endif
        </section>
    @elseif ($tab === 'applications')
        <x-ui.card :padding="false">
            <div class="flex items-center justify-between gap-3 px-5 py-4 sm:px-6">
                <h2 class="text-sm font-semibold text-ink">{{ __('Applications') }}</h2>
                <p class="font-mono text-xs text-muted">{{ $applications->count() }}</p>
            </div>
            @if ($applications->isEmpty())
                <p class="border-t border-hairline px-5 py-4 text-sm text-muted sm:px-6">{{ __('No applications yet.') }}</p>
            @else
                <div class="overflow-x-auto border-t border-hairline">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-subtle font-mono text-[10px] uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-5 py-3 font-medium sm:px-6">{{ __('Job') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Employer') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Status') }}</th>
                                <th class="px-5 py-3 font-medium sm:px-6">{{ __('Applied') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($applications as $application)
                                @php
                                    $listing = $application->jobListing;
                                    $hash = $listing ? app(\App\Support\Jobs\JobIdEncoder::class)->encode($listing->id) : null;
                                    $jobUrl = $hash === null ? null : ($portal === 'admin' ? route('admin.jobs.show', $hash) : route('institute.vacancies.show', $hash));
                                    $employerName = $listing?->company_name ?: $listing?->employer?->company_name;
                                    $employerUrl = null;
                                    if ($listing?->employer) {
                                        $employerUrl = $portal === 'admin'
                                            ? route('admin.employers.show', $listing->employer)
                                            : route('institute.employers.show', $listing->employer);
                                    }
                                @endphp
                                <tr wire:key="student-application-{{ $application->id }}">
                                    <td class="px-5 py-3 sm:px-6">
                                        @if ($jobUrl)
                                            <x-ui.entity-link :href="$jobUrl" class="text-sm font-medium">{{ $listing->title }}</x-ui.entity-link>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($employerUrl)
                                            <x-ui.entity-link :href="$employerUrl" class="text-sm">{{ $employerName }}</x-ui.entity-link>
                                        @else
                                            <span class="text-sm text-muted">{{ $employerName ?: '—' }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3"><x-ui.badge tone="subtle">{{ $application->status?->label() }}</x-ui.badge></td>
                                    <td class="px-5 py-3 font-mono text-xs text-muted sm:px-6">{{ $application->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-ui.card>
    @else
        <x-ui.card>
            <h2 class="text-sm font-semibold text-ink">{{ __('Review') }}</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Status') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ ucfirst((string) ($profile->documents_status?->value ?? 'pending')) }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Reviewed') }}</dt>
                    <dd class="mt-1 text-sm text-ink">
                        {{ $profile->documents_reviewed_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') ?? '—' }}
                        @if ($profile->documentsReviewedBy)
                            <span class="text-muted">· {{ $profile->documentsReviewedBy->name }}</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Passport number') }}</dt>
                    <dd class="mt-1 font-mono text-sm text-ink">{{ $profile->passport_no ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Residence number') }}</dt>
                    <dd class="mt-1 font-mono text-sm text-ink">{{ $profile->residence_doc_no ?: '—' }}{{ $profile->residence_doc_type ? ' · '.$profile->residence_doc_type : '' }}</dd>
                </div>
            </dl>
        </x-ui.card>

        <section class="overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card">
            <div class="border-b border-hairline px-5 py-4 sm:px-6">
                <h2 class="text-base font-semibold text-ink">{{ __('Files') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('CV, certificates, transcripts, and identity scans. PDF, JPG, or PNG, up to 5 MB.') }}</p>
            </div>
            @foreach ($files as $file)
                @if ($canUpload)
                    <x-student.file-slot
                        :label="$file['label']"
                        :hint="$file['hint']"
                        :path="$profile->{$file['column']}"
                        :model="$file['model']"
                        :download-url="$profile->{$file['column']} ? route('staff.documents.download', ['studentProfile' => $profile, 'kind' => $file['kind']]) : null"
                    />
                @else
                    <div class="flex items-center justify-between gap-3 border-b border-hairline px-5 py-4 last:border-b-0 sm:px-6">
                        <div>
                            <p class="text-sm font-medium text-ink">{{ $file['label'] }}</p>
                            <p class="mt-0.5 text-xs text-muted">{{ $profile->{$file['column']} ? __('On file') : $file['hint'] }}</p>
                        </div>
                        @if ($profile->{$file['column']})
                            <a href="{{ route('staff.documents.download', ['studentProfile' => $profile, 'kind' => $file['kind']]) }}" class="inline-flex rounded-lg border border-hairline bg-paper px-3 py-2 font-mono text-[11px] text-ink hover:border-ink">{{ __('Download') }}</a>
                        @endif
                    </div>
                @endif
            @endforeach
        </section>
    @endif
</div>
