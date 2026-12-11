<div class="mx-auto w-full max-w-4xl space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Sessions & Programs') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
                {{ __('Define teaching sessions (months + breaks), then degrees and programs. Class routines are uploaded separately under Class Routine.') }}
            </p>
        </div>
        <a
            href="{{ route('institute.academic.setup-guide') }}"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] text-ink transition-colors hover:border-ink"
        >
            {{ __('Setup guide') }}
        </a>
    </div>

    <div class="flex gap-2 font-mono text-[11px] uppercase tracking-wider">
        <button
            type="button"
            wire:click="showSessions"
            @class([
                'rounded-full px-3 py-1.5',
                'bg-ink text-paper' => $panel === 'sessions',
                'bg-subtle text-muted' => $panel !== 'sessions',
            ])
        >
            {{ __('Sessions') }}
        </button>
        <button
            type="button"
            wire:click="showPrograms"
            @class([
                'rounded-full px-3 py-1.5',
                'bg-ink text-paper' => $panel === 'programs',
                'bg-subtle text-muted' => $panel !== 'programs',
            ])
        >
            {{ __('Programs') }}
        </button>
    </div>

    @if ($panel === 'sessions')
        <section class="rounded-xl border border-hairline bg-paper p-5 sm:p-6 space-y-5">
            <div>
                <h2 class="text-lg font-semibold text-ink">{{ __('Academic sessions') }}</h2>
                <p class="mt-1 text-sm text-muted">
                    {{ __('Name each semester (e.g. Winter, Spring, Summer), set its month range, and optionally its break months.') }}
                </p>
            </div>

            @if ($sessions->isNotEmpty())
                <ul class="divide-y divide-hairline rounded-lg border border-hairline">
                    @foreach ($sessions as $session)
                        <li class="flex flex-col gap-2 px-4 py-3 sm:flex-row sm:items-center sm:justify-between" wire:key="session-{{ $session->id }}">
                            <div class="min-w-0">
                                <p class="font-medium text-ink">{{ $session->name }}</p>
                                <p class="mt-0.5 text-xs text-muted">
                                    {{ $session->rangeLabel() }}
                                    · {{ $session->is_teaching ? __('Teaching') : __('Non-teaching / break') }}
                                    @if ($session->breakRangeLabel())
                                        · {{ __('Break') }}: {{ $session->breakRangeLabel() }}
                                    @endif
                                </p>
                            </div>
                            <div class="flex gap-3 font-mono text-[11px]">
                                <button type="button" wire:click="editSession({{ $session->id }})" class="text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ __('Edit') }}</button>
                                <button type="button" wire:click="deleteSession({{ $session->id }})" wire:confirm="{{ __('Delete this session?') }}" class="text-muted hover:text-ink">{{ __('Delete') }}</button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            <form wire:submit="saveSession" class="space-y-4 border-t border-hairline pt-5">
                <h3 class="text-sm font-semibold text-ink">
                    {{ $editingSessionId ? __('Edit session') : __('Add session') }}
                </h3>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <x-form.label>{{ __('Semester name') }}</x-form.label>
                        <x-form.input wire:model="sessionName" placeholder="{{ __('e.g. Winter, Spring, Summer') }}" />
                        <x-form.error name="sessionName" />
                    </div>
                    <div class="flex items-end pb-1">
                        <label class="inline-flex items-center gap-2 text-sm text-ink">
                            <input type="checkbox" wire:model="sessionIsTeaching" class="rounded border-hairline" />
                            {{ __('Teaching session (students attend classes)') }}
                        </label>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <x-form.label>{{ __('Semester start month') }}</x-form.label>
                        <x-form.nice-select
                            model="sessionStartMonth"
                            :value="$sessionStartMonth"
                            :options="$monthOptions"
                            placeholder="{{ __('Select month') }}"
                        />
                        <x-form.error name="sessionStartMonth" />
                    </div>
                    <div>
                        <x-form.label>{{ __('Semester end month') }}</x-form.label>
                        <x-form.nice-select
                            model="sessionEndMonth"
                            :value="$sessionEndMonth"
                            :options="$monthOptions"
                            placeholder="{{ __('Select month') }}"
                        />
                        <x-form.error name="sessionEndMonth" />
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <x-form.label>{{ __('Break start month (optional)') }}</x-form.label>
                        <x-form.nice-select
                            model="sessionBreakStartMonth"
                            :value="$sessionBreakStartMonth"
                            :options="$monthOptions"
                            placeholder="{{ __('None') }}"
                        />
                        <x-form.error name="sessionBreakStartMonth" />
                    </div>
                    <div>
                        <x-form.label>{{ __('Break end month (optional)') }}</x-form.label>
                        <x-form.nice-select
                            model="sessionBreakEndMonth"
                            :value="$sessionBreakEndMonth"
                            :options="$monthOptions"
                            placeholder="{{ __('None') }}"
                        />
                        <x-form.error name="sessionBreakEndMonth" />
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper">
                        {{ $editingSessionId ? __('Save session') : __('Add session') }}
                    </button>
                    @if ($editingSessionId)
                        <button type="button" wire:click="cancelEditSession" class="rounded-lg border border-hairline px-4 py-2.5 font-mono text-xs text-ink">
                            {{ __('Cancel') }}
                        </button>
                    @endif
                </div>
            </form>
        </section>
    @endif

    @if ($panel === 'programs')
        @if ($selectedDegree || $selectedProgram)
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <span class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('You are in') }}</span>
                @if ($selectedDegree)
                    <button type="button" wire:click="clearFromDegree" class="inline-flex items-center gap-1.5 rounded-lg border border-hairline bg-paper px-2.5 py-1 text-ink">
                        {{ $selectedDegree->name }} <span class="text-muted">×</span>
                    </button>
                @endif
                @if ($selectedProgram)
                    <span class="text-hairline">/</span>
                    <button type="button" wire:click="clearFromProgram" class="inline-flex items-center gap-1.5 rounded-lg border border-hairline bg-paper px-2.5 py-1 text-ink">
                        {{ $selectedProgram->name }} <span class="text-muted">×</span>
                    </button>
                @endif
            </div>
        @endif

        @if ($programStep === 1)
            <section class="rounded-xl border border-hairline bg-paper p-5 sm:p-6">
                <h2 class="text-lg font-semibold text-ink">{{ __('Degree types') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('Students pick this first during onboarding.') }}</p>

                @if ($degreeTypes->isEmpty())
                    <p class="mt-6 text-sm text-muted">{{ __('No degree types yet.') }}</p>
                @else
                    <ul class="mt-5 grid gap-2 sm:grid-cols-2">
                        @foreach ($degreeTypes as $degree)
                            <li>
                                <button type="button" wire:click="selectDegreeType({{ $degree->id }})" class="w-full rounded-lg border border-hairline px-4 py-3 text-left text-sm font-medium text-ink hover:border-ink hover:bg-subtle/50">
                                    {{ $degree->name }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form wire:submit="saveDegreeType" class="mt-6 flex flex-col gap-2 border-t border-hairline pt-5 sm:flex-row sm:items-start">
                    <div class="min-w-0 flex-1">
                        <x-form.label>{{ __('New degree type') }}</x-form.label>
                        <x-form.input wire:model="degreeName" placeholder="{{ __('e.g. MSc') }}" />
                        <x-form.error name="degreeName" />
                    </div>
                    <button type="submit" class="rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper sm:mt-6">{{ __('Add degree') }}</button>
                </form>
            </section>
        @endif

        @if ($programStep >= 2)
            <section class="rounded-xl border border-hairline bg-paper p-5 sm:p-6">
                <h2 class="text-lg font-semibold text-ink">{{ __('Programs') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('Set teaching semester count. The last semester is thesis / no classes.') }}</p>

                @if ($programs->isEmpty())
                    <p class="mt-6 text-sm text-muted">{{ __('No programs under this degree yet.') }}</p>
                @else
                    <ul class="mt-5 grid gap-2">
                        @foreach ($programs as $program)
                            <li class="rounded-lg border border-hairline px-4 py-3 text-sm">
                                <span class="font-medium text-ink">{{ $program->name }}</span>
                                <span class="mt-0.5 block font-mono text-[10px] uppercase tracking-wider text-muted">
                                    {{ __(':count teaching semesters', ['count' => $program->teaching_semester_count]) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form wire:submit="saveProgram" class="mt-6 space-y-3 border-t border-hairline pt-5">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <x-form.label>{{ __('Program name') }}</x-form.label>
                            <x-form.input wire:model="programName" />
                            <x-form.error name="programName" />
                        </div>
                        <div>
                            <x-form.label>{{ __('Department (optional)') }}</x-form.label>
                            <x-form.input wire:model="programDepartment" />
                        </div>
                    </div>
                    <div class="max-w-xs">
                        <x-form.label>{{ __('Teaching semester count') }}</x-form.label>
                        <x-form.input type="number" min="2" max="20" wire:model="programTeachingSemesterCount" />
                        <x-form.error name="programTeachingSemesterCount" />
                    </div>
                    <button type="submit" class="rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper">{{ __('Add program') }}</button>
                </form>
            </section>
        @endif
    @endif
</div>
