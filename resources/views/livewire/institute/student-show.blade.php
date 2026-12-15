@php
    use App\Enums\DocumentsStatus;
    use Illuminate\Support\Str;

    $statusLabel = match ($profile->student_status?->value) {
        'cypriot' => __('Cypriot'),
        'eu' => __('EU / EEA'),
        'third_country' => __('Third country'),
        default => '—',
    };

    $docs = $profile->documents_status;
    $docsTone = match ($docs) {
        DocumentsStatus::Approved => 'ink',
        DocumentsStatus::Rejected => 'subtle',
        default => 'subtle',
    };
    $docsLabel = strtoupper($docs?->value ?? '—');

    $dayNames = [
        'Mon' => __('Monday'),
        'Tue' => __('Tuesday'),
        'Wed' => __('Wednesday'),
        'Thu' => __('Thursday'),
        'Fri' => __('Friday'),
        'Sat' => __('Saturday'),
        'Sun' => __('Sunday'),
    ];

    $isAlumni = $profile->user?->hasRole('alumni') || ($resolution['reason'] ?? null) === 'after_program_end';

    $semesterLabel = match (true) {
        $isAlumni => __('Alumni'),
        (bool) $resolution['semester_number'] && $resolution['is_last_no_classes'] => __('Semester :n · Thesis', ['n' => $resolution['semester_number']]),
        (bool) $resolution['semester_number'] => __('Semester :n', ['n' => $resolution['semester_number']]),
        ($resolution['reason'] ?? null) === 'summer_break' => __('Break'),
        default => null,
    };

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
@endphp

<div class="mx-auto w-full max-w-6xl space-y-6">
    {{-- Identity --}}
    <header class="overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card">
        <div class="border-b border-hairline bg-subtle/50 px-5 py-4 sm:px-6">
            <a
                href="{{ route('institute.students') }}"
                wire:navigate
                class="font-mono text-[11px] text-muted underline decoration-hairline underline-offset-2 hover:text-ink hover:decoration-ink"
            >
                ← {{ __('Back to students') }}
            </a>
        </div>

        <div class="space-y-5 px-5 py-5 sm:px-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0 space-y-3">
                <div class="space-y-2">
                    <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $profile->user?->name }}</h1>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-ui.badge tone="subtle">{{ $isAlumni ? __('Alumni') : __('Student') }}</x-ui.badge>
                        <x-ui.badge :tone="$docsTone">{{ $docsLabel }}</x-ui.badge>
                    </div>
                </div>
                @php
                    $programme = trim(($profile->degreeType?->name ? $profile->degreeType->name.' · ' : '').($profile->program?->name ?? ''));
                    $contextParts = [];
                    if ($semesterLabel && ! ($isAlumni && $semesterLabel === __('Alumni'))) {
                        $contextParts[] = $semesterLabel;
                    }
                    if ($profile->academicSession) {
                        $contextParts[] = trim($profile->academicSession->name.' '.$profile->start_year);
                    }
                @endphp
                <div class="space-y-1">
                    <p class="text-sm font-medium text-ink">{{ $programme !== '' ? $programme : '—' }}</p>
                    @if ($contextParts !== [])
                        <p class="text-sm text-muted">{{ implode(' · ', $contextParts) }}</p>
                    @endif
                </div>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-2 self-start">
                @if ($editing)
                    <button type="button" wire:click="cancelEditing" class="inline-flex h-9 items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 text-sm font-medium text-ink hover:border-ink">
                        {{ __('Cancel edit') }}
                    </button>
                @else
                    <button type="button" wire:click="startEditing" class="inline-flex h-9 items-center justify-center rounded-lg bg-ink px-3.5 text-sm font-medium text-paper hover:opacity-90">
                        {{ __('Edit student') }}
                    </button>
                @endif
                <button type="button" wire:click="openDeleteModal" class="inline-flex h-9 items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 text-sm font-medium text-red-700 hover:border-red-700">
                    {{ __('Delete student') }}
                </button>
                @if ($isPending)
                    <a
                        href="{{ route('institute.approvals.students') }}"
                        wire:navigate
                        class="inline-flex h-9 items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 text-sm font-medium text-ink hover:border-ink"
                    >
                        {{ __('Approvals queue') }}
                    </a>
                @endif
                @if ($canApprove)
                    <button
                        type="button"
                        wire:click="openApproveModal"
                        class="inline-flex h-9 items-center justify-center rounded-lg bg-ink px-3.5 text-sm font-medium text-paper hover:opacity-90"
                    >
                        {{ __('Approve') }}
                    </button>
                @endif
                @if ($canReject)
                    <button
                        type="button"
                        wire:click="openRejectModal"
                        class="inline-flex h-9 items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 text-sm font-medium text-ink hover:border-ink"
                    >
                        {{ $docs === DocumentsStatus::Approved ? __('Revoke') : __('Reject') }}
                    </button>
                @endif
            </div>
            </div>

            <dl class="grid gap-x-8 gap-y-4 border-t border-hairline pt-5 text-sm sm:grid-cols-3">
                <div class="min-w-0">
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Email') }}</dt>
                    <dd class="mt-1.5 truncate text-ink">
                        @if ($profile->user?->email)
                            <a href="mailto:{{ $profile->user->email }}" class="underline decoration-transparent underline-offset-4 hover:decoration-ink">{{ $profile->user->email }}</a>
                        @else
                            —
                        @endif
                    </dd>
                </div>
                <div class="min-w-0">
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Student ID') }}</dt>
                    <dd class="mt-1.5 font-mono text-ink">{{ $profile->student_id ?: '—' }}</dd>
                </div>
                <div class="min-w-0">
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Status') }}</dt>
                    <dd class="mt-1.5 text-ink">{{ $statusLabel }}</dd>
                </div>
            </dl>
        </div>

        @if ($docs === DocumentsStatus::Rejected && filled($profile->documents_rejection_reason))
            <div class="border-t border-hairline bg-subtle/40 px-5 py-3 sm:px-6">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Rejection reason') }}</p>
                <p class="mt-1 text-sm text-ink">{{ $profile->documents_rejection_reason }}</p>
            </div>
        @endif
    </header>

    <section class="overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card">
        <div class="border-b border-hairline px-5 py-4 sm:px-6">
            <h2 class="text-base font-semibold text-ink">{{ __('Files') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('CV, certificates, transcripts, and identity scans. PDF, JPG, or PNG, up to 5 MB.') }}</p>
        </div>
        @php
            $fileRows = [
                ['label' => __('CV'), 'hint' => __('No CV uploaded yet.'), 'column' => 'cv_path', 'kind' => 'cv', 'model' => 'cv_upload'],
                ['label' => __('Certificates'), 'hint' => __('Degree or award certificates.'), 'column' => 'certificate_path', 'kind' => 'certificate', 'model' => 'certificate_upload'],
                ['label' => __('Transcripts'), 'hint' => __('Official academic transcript.'), 'column' => 'transcript_path', 'kind' => 'transcript', 'model' => 'transcript_upload'],
                ['label' => __('Passport / ID scan'), 'hint' => __('Identity document scan.'), 'column' => 'passport_document_path', 'kind' => 'passport', 'model' => 'passport_upload'],
            ];
            if ($needsResidence) {
                $fileRows[] = ['label' => $residenceLabel ?: __('Residence document'), 'hint' => __('Residence document scan.'), 'column' => 'residence_document_path', 'kind' => 'residence', 'model' => 'residence_upload'];
            }
        @endphp
        @foreach ($fileRows as $file)
            <x-student.file-slot
                :label="$file['label']"
                :hint="$file['hint']"
                :path="$profile->{$file['column']}"
                :model="$file['model']"
                :download-url="$profile->{$file['column']} ? route('staff.documents.download', ['studentProfile' => $profile, 'kind' => $file['kind']]) : null"
            />
        @endforeach
    </section>

    @if ($editing)
        <form wire:submit="saveStudent" class="space-y-5 rounded-2xl border border-hairline bg-paper p-5 shadow-card sm:p-6">
            <div>
                <h2 class="text-base font-semibold text-ink">{{ __('Edit student record') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('Update this student’s account and profile. Changes apply immediately.') }}</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.field>
                    <x-form.label required>{{ __('Name') }}</x-form.label>
                    <x-form.input wire:model="name" type="text" />
                    <x-form.error name="name" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Email') }}</x-form.label>
                    <x-form.input wire:model="email" type="email" />
                    <x-form.error name="email" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Student ID') }}</x-form.label>
                    <x-form.input wire:model="student_id" type="text" />
                    <x-form.error name="student_id" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Status') }}</x-form.label>
                    <x-form.nice-select
                        model="student_status"
                        :value="$student_status"
                        :placeholder="__('Select status')"
                        :options="[
                            ['value' => 'cypriot', 'label' => __('Cypriot')],
                            ['value' => 'eu', 'label' => __('EU / EEA')],
                            ['value' => 'third_country', 'label' => __('Third country')],
                        ]"
                    />
                    <x-form.error name="student_status" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Degree') }}</x-form.label>
                    <x-form.nice-select
                        model="degree_type_id"
                        :value="$degree_type_id"
                        :placeholder="__('Select degree')"
                        :options="$degreeTypes->map(fn ($degree) => ['value' => $degree->id, 'label' => $degree->name])->values()->all()"
                    />
                    <x-form.error name="degree_type_id" />
                </x-form.field>
                <x-form.field class="sm:col-span-2">
                    <x-form.label required>{{ __('Programme') }}</x-form.label>
                    <x-form.select2
                        model="program_id"
                        :value="$program_id"
                        :placeholder="__('Search programme')"
                        :options="$programs->map(fn ($program) => ['value' => $program->id, 'label' => trim(($program->degreeType?->name ? $program->degreeType->name.' · ' : '').$program->name)])->values()->all()"
                    />
                    <x-form.error name="program_id" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Session') }}</x-form.label>
                    <x-form.nice-select
                        model="academic_session_id"
                        :value="$academic_session_id"
                        :placeholder="__('Select session')"
                        :options="$sessions->map(fn ($session) => ['value' => $session->id, 'label' => $session->name])->values()->all()"
                    />
                    <x-form.error name="academic_session_id" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Start year') }}</x-form.label>
                    <x-form.input wire:model="start_year" type="number" />
                    <x-form.error name="start_year" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Weekly hour cap') }}</x-form.label>
                    <x-form.input wire:model="max_weekly_hours" type="number" />
                    <x-form.error name="max_weekly_hours" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('House address') }}</x-form.label>
                    <x-form.input wire:model="house_address" type="text" />
                    <x-form.error name="house_address" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Phone') }}</x-form.label>
                    <x-form.input wire:model="phone" type="text" />
                    <x-form.error name="phone" />
                </x-form.field>
                <x-form.field>
                    <x-form.label>{{ __('Secondary / WhatsApp') }}</x-form.label>
                    <x-form.input wire:model="secondary_phone" type="text" />
                    <x-form.error name="secondary_phone" />
                </x-form.field>
                <x-form.field>
                    <x-form.label>{{ __('Emergency contact') }}</x-form.label>
                    <x-form.input wire:model="emergency_contact_name" type="text" />
                    <x-form.error name="emergency_contact_name" />
                </x-form.field>
                <x-form.field>
                    <x-form.label>{{ __('Emergency phone') }}</x-form.label>
                    <x-form.input wire:model="emergency_contact_phone" type="text" />
                    <x-form.error name="emergency_contact_phone" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Preferred contact') }}</x-form.label>
                    <x-form.nice-select
                        model="preferred_contact_method"
                        :value="$preferred_contact_method"
                        :placeholder="__('Select method')"
                        :options="[
                            ['value' => 'email', 'label' => __('Email')],
                            ['value' => 'phone', 'label' => __('Phone')],
                            ['value' => 'whatsapp', 'label' => __('WhatsApp')],
                        ]"
                    />
                    <x-form.error name="preferred_contact_method" />
                </x-form.field>
                <x-form.field>
                    <x-form.label>{{ __('Passport or national ID') }}</x-form.label>
                    <x-form.input wire:model="passport_no" type="text" />
                    <x-form.error name="passport_no" />
                </x-form.field>
                <x-form.field>
                    <x-form.label>{{ __('Residence document number') }}</x-form.label>
                    <x-form.input wire:model="residence_doc_no" type="text" />
                    <x-form.error name="residence_doc_no" />
                </x-form.field>
                <x-form.field>
                    <x-form.label>{{ __('Documents') }}</x-form.label>
                    <x-form.nice-select
                        model="documents_status"
                        :value="$documents_status"
                        :placeholder="__('Not reviewed')"
                        :options="[
                            ['value' => 'pending', 'label' => __('Pending')],
                            ['value' => 'approved', 'label' => __('Approved')],
                            ['value' => 'rejected', 'label' => __('Rejected')],
                        ]"
                    />
                    <x-form.error name="documents_status" />
                </x-form.field>
            </div>

            <div class="flex flex-wrap gap-x-6 gap-y-3">
                <x-form.checkbox wire:model="is_first_semester">{{ __('First semester') }}</x-form.checkbox>
                <x-form.checkbox wire:model="has_no_job_experience">{{ __('No job experience') }}</x-form.checkbox>
            </div>

            <div class="flex justify-end border-t border-hairline pt-4">
                <button type="submit" class="inline-flex rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper hover:opacity-90">
                    {{ __('Save student') }}
                </button>
            </div>
        </form>
    @endif

    {{-- Snapshot --}}
    <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-hairline bg-paper px-4 py-3.5 shadow-card">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Start session') }}</p>
            <p class="mt-1 text-sm font-semibold text-ink">
                {{ $profile->academicSession?->name ?? '—' }}
                @if ($profile->start_year) {{ $profile->start_year }} @endif
            </p>
        </div>
        <div class="rounded-2xl border border-hairline bg-paper px-4 py-3.5 shadow-card">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Active semester') }}</p>
            <p class="mt-1 text-sm font-semibold text-ink">{{ $semesterLabel ?? '—' }}</p>
        </div>
        <div class="rounded-2xl border border-hairline bg-paper px-4 py-3.5 shadow-card">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Hours cap') }}</p>
            @if ($isAlumni)
                <p class="mt-1 text-sm font-semibold text-ink">{{ __('Open for work') }}</p>
                <p class="mt-0.5 text-xs text-muted">{{ __('Programme finished. Internships and hiring positions are allowed.') }}</p>
            @elseif ($resolution['is_last_no_classes'])
                <p class="mt-1 text-sm font-semibold text-ink">{{ __('Open for work') }}</p>
                <p class="mt-0.5 text-xs text-muted">{{ __('Thesis semester. Internships and hiring positions are allowed.') }}</p>
            @else
                <p class="mt-1 text-sm font-semibold text-ink">{{ $profile->max_weekly_hours ?? '—' }} {{ __('hrs / week') }}</p>
            @endif
        </div>
        <div class="rounded-2xl border border-hairline bg-paper px-4 py-3.5 shadow-card">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Phone') }}</p>
            <p class="mt-1 font-mono text-sm font-semibold text-ink">{{ $profile->phone ?: '—' }}</p>
        </div>
    </section>

    {{-- Class routine --}}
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
                    @elseif ($resolution['is_teaching'])
                        {{ __('No published routine matches this student’s program and semester yet.') }}
                    @elseif ($isAlumni)
                        {{ __('This student has finished the programme and is now an alumnus. There is no class routine.') }}
                    @elseif ($resolution['is_last_no_classes'])
                        {{ __('Thesis semester. There are no classes, so internships and hiring positions are open.') }}
                    @elseif ($resolution['reason'] === 'summer_break')
                        {{ __('Currently in a break / non-teaching period.') }}
                    @else
                        {{ __('Class routine is not available for this student right now.') }}
                    @endif
                </p>
            </div>
            @if ($totalRoutineSlots > 0)
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-subtle px-2.5 py-1 font-mono text-[11px] text-muted">
                        {{ $totalRoutineSlots }} {{ __('classes') }}
                    </span>
                    @if ($semesterLabel)
                        <span class="rounded-full bg-subtle px-2.5 py-1 font-mono text-[11px] text-muted">{{ $semesterLabel }}</span>
                    @endif
                </div>
            @endif
        </div>

        @if ($totalRoutineSlots > 0)
            <div class="flex gap-1 overflow-x-auto border-b border-hairline px-4 py-3 sm:px-6">
                <button
                    type="button"
                    wire:click="setRoutineDay('all')"
                    @class([
                        'shrink-0 rounded-full px-3 py-1.5 font-mono text-[11px] transition-colors',
                        'bg-ink text-paper' => $routineDay === 'all',
                        'bg-subtle text-muted hover:text-ink' => $routineDay !== 'all',
                    ])
                >
                    {{ __('Week') }}
                </button>
                @foreach ($routineDays as $day)
                    @continue($routineCounts[$day] === 0 && $routineDay !== $day)
                    <button
                        type="button"
                        wire:click="setRoutineDay('{{ $day }}')"
                        @class([
                            'shrink-0 rounded-full px-3 py-1.5 font-mono text-[11px] transition-colors',
                            'bg-ink text-paper' => $routineDay === $day,
                            'bg-subtle text-muted hover:text-ink' => $routineDay !== $day,
                        ])
                    >
                        {{ __($day) }}
                        <span class="tabular-nums opacity-70">({{ $routineCounts[$day] }})</span>
                    </button>
                @endforeach
            </div>

            <div @class([
                'grid gap-3 p-4 sm:p-6',
                'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4' => $routineDay === 'all',
                'grid-cols-1 md:grid-cols-2' => $routineDay !== 'all',
            ])>
                @foreach ($visibleRoutineDays as $day)
                    @continue($routineDay === 'all' && $routineCounts[$day] === 0)
                    <div wire:key="student-routine-{{ $day }}" class="flex flex-col overflow-hidden rounded-xl border border-hairline bg-subtle/20">
                        <div class="flex items-center justify-between border-b border-hairline bg-subtle/60 px-3.5 py-2.5">
                            <div>
                                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __($day) }}</p>
                                <p class="text-sm font-semibold text-ink">{{ $dayNames[$day] }}</p>
                            </div>
                            <span class="rounded-full bg-paper px-2 py-0.5 font-mono text-[10px] tabular-nums text-muted">
                                {{ $routineCounts[$day] }}
                            </span>
                        </div>
                        <ul class="flex-1 space-y-2 p-3">
                            @forelse ($slotsByDay[$day] as $slot)
                                <li class="rounded-lg border border-hairline bg-paper px-3 py-2.5">
                                    <p class="font-mono text-[11px] font-medium tabular-nums text-ink">
                                        {{ Str::substr((string) $slot->start_time, 0, 5) }}
                                        <span class="text-muted">–</span>
                                        {{ Str::substr((string) $slot->end_time, 0, 5) }}
                                    </p>
                                    <p class="mt-1 text-sm font-medium leading-snug text-ink">
                                        {{ $slot->displayTitle() }}
                                    </p>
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
        @elseif ($resolution['is_teaching'])
            <div class="px-5 py-4 sm:px-6">
                <a
                    href="{{ route('institute.academic.class-routine') }}"
                    wire:navigate
                    class="inline-flex rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] hover:border-ink"
                >
                    {{ __('Open class routines →') }}
                </a>
            </div>
        @endif
    </section>

    {{-- Details --}}
    <div class="grid gap-4 lg:grid-cols-2">
        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card sm:p-6">
            <h2 class="text-sm font-semibold text-ink">{{ __('Contact & documents') }}</h2>
            <dl class="mt-4 divide-y divide-hairline text-sm">
                @foreach ([
                    __('Phone') => $profile->phone,
                    __('Secondary phone') => $profile->secondary_phone,
                    __('Preferred contact') => $profile->preferred_contact_method ? ucfirst((string) $profile->preferred_contact_method) : null,
                    __('Address') => $profile->house_address,
                    __('Emergency contact') => trim(($profile->emergency_contact_name ?: '').($profile->emergency_contact_phone ? ' · '.$profile->emergency_contact_phone : '')),
                    __('Passport / ID') => filled($profile->passport_no) ? $profile->passport_no : null,
                ] as $label => $value)
                    <div class="flex items-start justify-between gap-4 py-3 first:pt-0">
                        <dt class="shrink-0 text-muted">{{ $label }}</dt>
                        <dd class="max-w-[65%] text-right text-ink">{{ $value !== null && $value !== '' ? $value : '—' }}</dd>
                    </div>
                @endforeach
                @if ($needsResidence)
                    <div class="flex items-start justify-between gap-4 py-3">
                        <dt class="shrink-0 text-muted">{{ $residenceLabel ?: __('Residence document') }}</dt>
                        <dd class="max-w-[65%] text-right font-mono text-xs text-ink">{{ filled($profile->residence_doc_no) ? $profile->residence_doc_no : '—' }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card sm:p-6">
            <h2 class="text-sm font-semibold text-ink">{{ __('Background') }}</h2>

            <div class="mt-4">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Education') }}</p>
                @if ($profile->educations->isEmpty())
                    <p class="mt-2 text-sm text-muted">{{ __('No education history added.') }}</p>
                @else
                    <ul class="mt-2 divide-y divide-hairline">
                        @foreach ($profile->educations as $education)
                            <li class="py-3 first:pt-0">
                                <p class="text-sm font-medium text-ink">{{ $education->institution }}</p>
                                <p class="mt-0.5 text-xs text-muted">
                                    {{ $education->programme ?: __('Programme not listed') }}
                                    @if ($education->level) · {{ $education->level }} @endif
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="mt-5 border-t border-hairline pt-4">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Experience & skills') }}</p>
                @if ($profile->has_no_job_experience)
                    <p class="mt-2 text-sm text-muted">{{ __('No work experience reported.') }}</p>
                @elseif ($profile->experiences->isNotEmpty())
                    <ul class="mt-2 space-y-1.5">
                        @foreach ($profile->experiences->take(4) as $experience)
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
        </section>
    </div>

    <x-portal.modal wire:model="deleteModalOpen" :title="__('Delete student')" maxWidth="max-w-md">
        <p class="text-sm leading-relaxed text-muted">
            {{ __('This permanently removes :name and their applications, documents, and profile. This cannot be undone.', ['name' => $profile->user?->name ?? __('this student')]) }}
        </p>
        <x-slot:footer>
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="closeDeleteModal" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">
                    {{ __('Cancel') }}
                </button>
                <button type="button" wire:click="deleteStudent" class="rounded-lg bg-red-700 px-3.5 py-2 font-mono text-[11px] text-white hover:bg-red-800">
                    {{ __('Delete student') }}
                </button>
            </div>
        </x-slot:footer>
    </x-portal.modal>

    <x-portal.modal wire:model="approveModalOpen" :title="__('Approve documents')" maxWidth="max-w-md">
        <p class="text-sm leading-relaxed text-muted">
            {{ __('This lets the student apply to verified jobs. You can revoke approval later if needed.') }}
        </p>
        <x-slot:footer>
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="closeApproveModal" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">
                    {{ __('Cancel') }}
                </button>
                <button type="button" wire:click="approve" wire:loading.attr="disabled" class="rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper disabled:opacity-60">
                    <span wire:loading.remove wire:target="approve">{{ __('Confirm approve') }}</span>
                    <span wire:loading wire:target="approve">{{ __('Approving…') }}</span>
                </button>
            </div>
        </x-slot:footer>
    </x-portal.modal>

    <x-portal.modal
        wire:model="rejectModalOpen"
        :title="$docs === DocumentsStatus::Approved ? __('Revoke approval') : __('Reject documents')"
        maxWidth="max-w-md"
    >
        <div class="space-y-3">
            <p class="text-sm leading-relaxed text-muted">
                @if ($docs === DocumentsStatus::Approved)
                    {{ __('The student will lose apply access until documents are approved again. Please explain why.') }}
                @else
                    {{ __('Tell the student what to fix. They will see this reason on their portal.') }}
                @endif
            </p>
            <x-form.field>
                <x-form.label required>{{ __('Reason') }}</x-form.label>
                <x-form.textarea
                    wire:model="rejectionReason"
                    rows="3"
                    placeholder="{{ __('Explain what needs to be fixed…') }}"
                />
                <x-form.error name="reason" />
            </x-form.field>
        </div>
        <x-slot:footer>
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="closeRejectModal" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">
                    {{ __('Cancel') }}
                </button>
                <button type="button" wire:click="reject" wire:loading.attr="disabled" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink disabled:opacity-60">
                    <span wire:loading.remove wire:target="reject">{{ __('Confirm') }}</span>
                    <span wire:loading wire:target="reject">{{ __('Saving…') }}</span>
                </button>
            </div>
        </x-slot:footer>
    </x-portal.modal>
</div>
