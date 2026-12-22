@php
    $student = $students->first();
    $profile?->loadMissing(['institution', 'program', 'degreeType']);
    $userName = auth()->user()?->name ?? ($student['name'] ?? '');
    $userEmail = auth()->user()?->email ?? '';
    $studentId = $profile?->student_id ?: ($student['id'] ?? '—');
    $institutionName = $profile?->institution?->name ?? __('Your institute');
    $programmeName = trim(($profile?->degreeType?->name ? $profile->degreeType->name.' · ' : '').($profile?->program?->name ?? ''));
    $hoursCap = $profile?->max_weekly_hours ? $profile->max_weekly_hours.'h/wk' : ($student['hours'] ?? '—');
    $showCv = in_array($filter, ['all', 'cv'], true);
    $showHours = in_array($filter, ['all', 'hours'], true);
@endphp

<div class="max-w-7xl mx-auto space-y-6">
    <div class="max-w-7xl mx-auto space-y-6">
        <div>
            <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Documents and weekly hours') }}</span>
            <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">{{ __('CV and work summary') }}</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <x-ui.card :padding="false" class="lg:col-span-7 overflow-hidden" id="certificate">
                <div class="px-6 py-4 bg-ink text-paper flex items-center justify-between">
                    <div class="flex items-center gap-2 font-mono text-xs">
                        <span class="w-2 h-2 rounded-full bg-paper"></span>
                        <span>{{ __('SIMULATED DOCUMENT SUMMARY') }}</span>
                    </div>
                    <span class="font-mono text-[11px] text-neutral-300">2026–2027</span>
                </div>
                <div class="p-6 sm:p-7 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-hairline">
                        <div>
                            <p class="font-mono text-[11px] text-muted uppercase">{{ __('Student record') }}</p>
                            <h2 class="text-xl font-semibold text-ink mt-0.5">{{ $userName }}</h2>
                            <p class="font-mono text-xs text-muted mt-0.5">{{ $userEmail }}</p>
                        </div>
                        <div class="px-3.5 py-2 bg-subtle border border-hairline rounded-xl font-mono text-xs text-ink">
                            ID: {{ $studentId }}
                        </div>
                    </div>

                    <x-seal.work-right
                        label="{{ __('Simulated campus review') }}"
                        status="ACTIVE"
                        :detail="$hoursCap . ' • ' . $institutionName"
                    >
                        <p class="font-mono text-[10px] text-muted mt-2">{{ __('Documents') }}: {{ strtoupper((string) ($profile?->documents_status?->value ?? '—')) }}</p>
                    </x-seal.work-right>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-4 bg-subtle border border-hairline rounded-xl space-y-1">
                            <span class="font-mono text-[10px] text-muted uppercase">Issuing Institute</span>
                            <p class="font-semibold text-ink">{{ $institutionName }}</p>
                            <p class="text-muted">{{ $programmeName !== '' ? $programmeName : '—' }}</p>
                        </div>
                        <div class="p-4 bg-subtle border border-hairline rounded-xl space-y-1">
                            <span class="font-mono text-[10px] text-muted uppercase">{{ __('Weekly hours') }}</span>
                            <p class="font-semibold text-ink">{{ $hoursCap }}</p>
                            <p class="text-muted">{{ __('Your own weekly hour limit on this prototype.') }}</p>
                        </div>
                        <div class="p-4 bg-subtle border border-hairline rounded-xl space-y-1">
                            <span class="font-mono text-[10px] text-muted uppercase">{{ __('Student ID') }}</span>
                            <p class="font-mono font-semibold text-ink">{{ $studentId }}</p>
                            <p class="text-muted">{{ __('Shown with your applications.') }}</p>
                        </div>
                        <div class="p-4 bg-subtle border border-hairline rounded-xl space-y-1">
                            <span class="font-mono text-[10px] text-muted uppercase">Cohort</span>
                            <p class="font-semibold text-ink">{{ $student['cohort'] ?? 'Term-Time' }}</p>
                            <p class="text-muted">{{ $hoursCap }} {{ __('weekly hour limit') }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <button type="button" class="px-4 py-2.5 bg-ink text-paper text-xs font-mono rounded-xl shadow-soft hover:bg-neutral-800 transition-colors">
                            {{ __('Copy student ID') }}
                        </button>
                        <button type="button" class="px-4 py-2.5 bg-paper border border-hairline text-ink text-xs font-mono rounded-xl shadow-soft hover:border-ink transition-colors">
                            {{ __('Download summary') }}
                        </button>
                    </div>
                </div>
            </x-ui.card>

            <div class="lg:col-span-5 space-y-6">
                @if ($showCv && $profile)
                    <x-ui.card :padding="false" class="overflow-hidden" id="cv">
                        <div class="border-b border-hairline px-5 py-4">
                            <span class="font-mono text-xs font-semibold uppercase">CV, certificates &amp; transcripts</span>
                            <p class="mt-1 text-xs text-muted">{{ __('PDF, JPG, or PNG, up to 5 MB. The career office can open these files.') }}</p>
                        </div>
                        <x-student.file-slot
                            :label="__('CV')"
                            :hint="__('No CV uploaded yet.')"
                            :path="$profile->cv_path"
                            model="cv_upload"
                            :download-url="$profile->cv_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'cv']) : null"
                        />
                        <x-student.file-slot
                            :label="__('Certificates')"
                            :hint="__('Degree or award certificates.')"
                            :path="$profile->certificate_path"
                            model="certificate_upload"
                            :download-url="$profile->certificate_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'certificate']) : null"
                        />
                        <x-student.file-slot
                            :label="__('Transcripts')"
                            :hint="__('Official academic transcript.')"
                            :path="$profile->transcript_path"
                            model="transcript_upload"
                            :download-url="$profile->transcript_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'transcript']) : null"
                        />
                    </x-ui.card>
                @endif

                @if ($showHours)
                    <x-ui.card class="space-y-4" id="hours">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-semibold uppercase">{{ __('Weekly hour limit') }}</span>
                            <span class="font-mono text-xs font-semibold text-ink">{{ $usedHours }} / {{ $weeklyLimit }} HRS</span>
                        </div>
                        <p class="text-xs text-muted leading-relaxed">
                            {{ __('This is the weekly hour limit saved on your profile, plus hours already accepted and any outside work recorded on your timetable. The prototype uses that limit as a hard constraint. It does not apply a statutory or work-permit hour cap.') }}
                        </p>
                        <div class="w-full h-2 bg-subtle border border-hairline rounded-full overflow-hidden">
                            <div class="h-full bg-ink" style="width: {{ $weeklyLimit > 0 ? min(100, (int) round(($usedHours / $weeklyLimit) * 100)) : 0 }}%"></div>
                        </div>
                        <p class="font-mono text-[11px] text-muted">{{ __('Hours shown from your profile and accepted work') }}</p>
                    </x-ui.card>
                @endif
            </div>
        </div>
    </div>
</div>