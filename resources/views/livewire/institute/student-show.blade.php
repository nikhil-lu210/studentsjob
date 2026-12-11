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

    $semesterLabel = $resolution['semester_number']
        ? __('Semester :n', ['n' => $resolution['semester_number']])
        : null;

    $routineTitle = trim(implode(' ', array_filter([
        $routineSession?->name,
        $resolution['session_year'] ?? $routine?->session_year,
    ])));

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

        <div class="flex flex-col gap-5 px-5 py-5 sm:flex-row sm:items-start sm:justify-between sm:px-6">
            <div class="min-w-0 space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $profile->user?->name }}</h1>
                    <x-ui.badge :tone="$docsTone">{{ $docsLabel }}</x-ui.badge>
                </div>

                <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-muted">
                    <span>{{ $profile->user?->email }}</span>
                    <span class="font-mono text-xs">{{ __('ID') }} {{ $profile->student_id ?? '—' }}</span>
                    <span>{{ $statusLabel }}</span>
                </div>

                <div class="flex flex-wrap gap-2">
                    @if ($profile->degreeType || $profile->program)
                        <span class="inline-flex items-center rounded-lg border border-hairline bg-subtle px-2.5 py-1 text-xs text-ink">
                            {{ $profile->degreeType?->name }}
                            @if ($profile->degreeType && $profile->program) · @endif
                            {{ $profile->program?->name }}
                        </span>
                    @endif
                    @if ($semesterLabel)
                        <span class="inline-flex items-center rounded-lg border border-hairline bg-subtle px-2.5 py-1 font-mono text-[11px] text-ink">
                            {{ $semesterLabel }}
                        </span>
                    @endif
                    @if ($routineTitle !== '')
                        <span class="inline-flex items-center rounded-lg border border-hairline bg-subtle px-2.5 py-1 font-mono text-[11px] text-ink">
                            {{ $routineTitle }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex shrink-0 flex-wrap gap-2">
                @if ($isPending)
                    <a
                        href="{{ route('institute.approvals.students') }}"
                        wire:navigate
                        class="inline-flex items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink"
                    >
                        {{ __('Approvals queue') }}
                    </a>
                @endif
                @if ($canApprove)
                    <button
                        type="button"
                        wire:click="openApproveModal"
                        class="inline-flex items-center justify-center rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper hover:opacity-90"
                    >
                        {{ __('Approve') }}
                    </button>
                @endif
                @if ($canReject)
                    <button
                        type="button"
                        wire:click="openRejectModal"
                        class="inline-flex items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink"
                    >
                        {{ $docs === DocumentsStatus::Approved ? __('Revoke') : __('Reject') }}
                    </button>
                @endif
            </div>
        </div>

        @if ($docs === DocumentsStatus::Rejected && filled($profile->documents_rejection_reason))
            <div class="border-t border-hairline bg-subtle/40 px-5 py-3 sm:px-6">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Rejection reason') }}</p>
                <p class="mt-1 text-sm text-ink">{{ $profile->documents_rejection_reason }}</p>
            </div>
        @endif
    </header>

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
            <p class="mt-1 text-sm font-semibold text-ink">
                {{ $semesterLabel ?? ($resolution['reason'] === 'summer_break' ? __('Break') : ($resolution['is_last_no_classes'] ? __('Final · no classes') : '—')) }}
            </p>
        </div>
        <div class="rounded-2xl border border-hairline bg-paper px-4 py-3.5 shadow-card">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Hours cap') }}</p>
            <p class="mt-1 text-sm font-semibold text-ink">{{ $profile->max_weekly_hours ?? '—' }} {{ __('hrs / week') }}</p>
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
                    @elseif ($resolution['is_last_no_classes'])
                        {{ __('Final semester — no classes expected on the official routine.') }}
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
        @else
            <div class="px-5 py-10 text-center sm:px-6">
                <p class="text-sm text-muted">
                    @if ($resolution['is_teaching'])
                        {{ __('Upload a class routine for this session, or add rows for this program and semester.') }}
                    @else
                        {{ __('Nothing to show for the current academic window.') }}
                    @endif
                </p>
                @if ($resolution['is_teaching'])
                    <a
                        href="{{ route('institute.academic.class-routine') }}"
                        wire:navigate
                        class="mt-4 inline-flex rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] hover:border-ink"
                    >
                        {{ __('Open class routines →') }}
                    </a>
                @endif
            </div>
        @endif
    </section>

    {{-- Details --}}
    <div class="grid gap-4 lg:grid-cols-2">
        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card sm:p-6">
            <h2 class="text-sm font-semibold text-ink">{{ __('Identity & documents') }}</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3 border-b border-hairline pb-3">
                    <dt class="text-muted">{{ __('Passport / ID') }}</dt>
                    <dd class="font-mono text-xs text-ink">{{ filled($profile->passport_no) ? __('On file') : '—' }}</dd>
                </div>
                @if ($needsResidence)
                    <div class="flex items-center justify-between gap-3 border-b border-hairline pb-3">
                        <dt class="text-muted">{{ $residenceLabel ?: __('Residence document') }}</dt>
                        <dd class="font-mono text-xs text-ink">{{ filled($profile->residence_doc_no) ? __('On file') : '—' }}</dd>
                    </div>
                @endif
                <div class="flex items-start justify-between gap-3 border-b border-hairline pb-3">
                    <dt class="text-muted">{{ __('Address') }}</dt>
                    <dd class="max-w-[60%] text-right text-ink">{{ $profile->house_address ?: '—' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted">{{ __('Emergency contact') }}</dt>
                    <dd class="max-w-[60%] text-right text-ink">
                        {{ $profile->emergency_contact_name ?: '—' }}
                        @if ($profile->emergency_contact_phone)
                            <span class="mt-0.5 block font-mono text-xs text-muted">{{ $profile->emergency_contact_phone }}</span>
                        @endif
                    </dd>
                </div>
            </dl>

            <div class="mt-5 space-y-2">
                <div class="flex items-center justify-between gap-3 rounded-xl border border-hairline bg-subtle/30 px-3.5 py-2.5">
                    <span class="text-sm text-ink">{{ __('Passport / ID scan') }}</span>
                    @if ($profile->passport_document_path)
                        <a href="{{ route('staff.documents.download', ['studentProfile' => $profile, 'kind' => 'passport']) }}" class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">
                            {{ __('Download') }}
                        </a>
                    @else
                        <span class="font-mono text-[11px] text-muted">{{ __('Missing') }}</span>
                    @endif
                </div>
                @if ($needsResidence)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-hairline bg-subtle/30 px-3.5 py-2.5">
                        <span class="text-sm text-ink">{{ $residenceLabel ?: __('Residence document') }}</span>
                        @if ($profile->residence_document_path)
                            <a href="{{ route('staff.documents.download', ['studentProfile' => $profile, 'kind' => 'residence']) }}" class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">
                                {{ __('Download') }}
                            </a>
                        @else
                            <span class="font-mono text-[11px] text-muted">{{ __('Missing') }}</span>
                        @endif
                    </div>
                @endif
            </div>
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
