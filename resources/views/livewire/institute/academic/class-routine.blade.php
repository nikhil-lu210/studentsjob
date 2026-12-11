<div class="mx-auto w-full max-w-3xl space-y-6">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0 space-y-1.5">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Class Routine') }}</h1>
            <p class="max-w-xl text-sm leading-relaxed text-muted">
                {{ __('Publish one timetable for the whole institute. Pick the year and session, then upload a CSV.') }}
            </p>
        </div>
        <a
            href="{{ route('institute.academic.calendar') }}"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-hairline px-3.5 py-2.5 font-mono text-[11px] text-ink transition-colors hover:border-ink"
        >
            {{ __('View calendar') }}
        </a>
    </header>

    {{-- Progress --}}
    <nav aria-label="{{ __('Upload steps') }}" class="overflow-x-auto">
        <ol class="flex min-w-max items-center gap-2 font-mono text-[10px] uppercase tracking-wider text-muted">
            @foreach ([
                1 => __('Choose session'),
                2 => __('Attach CSV'),
                3 => __('Published'),
            ] as $n => $label)
                <li @class([
                    'flex items-center gap-1.5 rounded-full px-2.5 py-1',
                    'bg-ink text-paper' => $step === $n,
                    'bg-subtle text-ink' => $step > $n,
                ])>
                    <span class="tabular-nums">{{ $n }}</span>
                    <span>{{ $label }}</span>
                </li>
                @if ($n < 3)
                    <li class="text-hairline" aria-hidden="true">→</li>
                @endif
            @endforeach
        </ol>
    </nav>

    @if ($uploadSucceeded && $uploadMessage)
        <div class="rounded-2xl border border-ink/20 bg-ink px-5 py-4 text-paper" role="status">
            <p class="text-sm font-medium">{{ $uploadMessage }}</p>
            <div class="mt-3 flex flex-wrap gap-2">
                <a
                    href="{{ route('institute.academic.calendar') }}"
                    wire:navigate
                    class="inline-flex rounded-lg bg-paper px-3.5 py-2 font-mono text-[11px] text-ink"
                >
                    {{ __('Open Academic calendar') }}
                </a>
                <button
                    type="button"
                    wire:click="$set('uploadSucceeded', false)"
                    class="inline-flex rounded-lg border border-paper/40 px-3.5 py-2 font-mono text-[11px] text-paper/90 hover:border-paper"
                >
                    {{ __('Upload another') }}
                </button>
            </div>
        </div>
    @endif

    @if ($sessions->isEmpty())
        <section class="rounded-2xl border border-dashed border-hairline bg-paper px-6 py-12 text-center">
            <p class="text-base font-medium text-ink">{{ __('No teaching sessions yet') }}</p>
            <p class="mx-auto mt-2 max-w-md text-sm text-muted">
                {{ __('Create Winter, Spring, or other teaching sessions before uploading a routine.') }}
            </p>
            <a
                href="{{ route('institute.academic.courses') }}"
                wire:navigate
                class="mt-5 inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper"
            >
                {{ __('Go to Sessions & Programs') }}
            </a>
        </section>
    @else
        <section class="rounded-2xl border border-hairline bg-paper p-5 sm:p-6 space-y-6">
            <form wire:submit="uploadRoutine" class="space-y-6">
                {{-- Step 1 --}}
                <div class="space-y-3">
                    <div class="flex items-baseline justify-between gap-3">
                        <h2 class="text-sm font-semibold text-ink">{{ __('1. Year & session') }}</h2>
                        @if ($previewLabel)
                            <p class="text-right font-mono text-[11px] text-muted">{{ $previewLabel }}</p>
                        @endif
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <x-form.label>{{ __('Year') }}</x-form.label>
                            <x-form.nice-select
                                model="sessionYear"
                                :value="$sessionYear"
                                :options="$yearOptions"
                                placeholder="{{ __('Select year') }}"
                            />
                            <x-form.error name="sessionYear" />
                            <p class="mt-1.5 text-xs text-muted">{{ __('Year the session starts.') }}</p>
                        </div>
                        <div>
                            <x-form.label>{{ __('Session') }}</x-form.label>
                            <x-form.nice-select
                                model="academicSessionId"
                                :value="$academicSessionId"
                                :options="$sessionOptions"
                                placeholder="{{ __('Select session') }}"
                            />
                            <x-form.error name="academicSessionId" />
                        </div>
                    </div>

                    @if ($existing)
                        <div class="flex items-start gap-3 rounded-xl bg-subtle/60 px-3.5 py-3 text-sm">
                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-ink">{{ __('Already published') }}</p>
                                <p class="mt-0.5 text-muted">
                                    {{ __(':count class slots on file. A new upload replaces them.', ['count' => $existing->slots_count]) }}
                                </p>
                            </div>
                        </div>
                    @elseif ($previewWindow)
                        <p class="rounded-xl bg-subtle/40 px-3.5 py-2.5 text-sm text-muted">
                            {{ __('No routine for this window yet — ready for first publish.') }}
                        </p>
                    @endif
                </div>

                {{-- Step 2 --}}
                <div class="space-y-3 border-t border-hairline pt-6">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <h2 class="text-sm font-semibold text-ink">{{ __('2. Routine file') }}</h2>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" wire:click="downloadTemplate" class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">
                                {{ __('Template') }}
                            </button>
                            <button type="button" wire:click="downloadDemo" class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">
                                {{ __('Demo file') }}
                            </button>
                            <button type="button" wire:click="downloadFormatGuide" class="font-mono text-[11px] text-muted underline decoration-hairline underline-offset-2 hover:text-ink hover:decoration-ink">
                                {{ __('Format guide') }}
                            </button>
                        </div>
                    </div>

                    <label
                        class="group relative flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border border-dashed border-hairline bg-subtle/30 px-4 py-10 text-center transition-colors hover:border-ink hover:bg-subtle/50"
                    >
                        <input
                            type="file"
                            wire:model="routineFile"
                            accept=".csv,text/csv"
                            class="absolute inset-0 cursor-pointer opacity-0"
                        />
                        <span class="font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('CSV') }}</span>
                        @if ($routineFile)
                            <span class="text-sm font-medium text-ink">{{ $routineFile->getClientOriginalName() }}</span>
                            <span class="text-xs text-muted">{{ __('Click to choose a different file') }}</span>
                        @else
                            <span class="text-sm font-medium text-ink">{{ __('Drop a CSV here or click to browse') }}</span>
                            <span class="max-w-xs text-xs text-muted">
                                {{ __('Header: day, start_time, end_time, degree, program, semester_number, subject_code, subject, location') }}
                            </span>
                        @endif
                    </label>

                    <div wire:loading wire:target="routineFile" class="text-xs text-muted">{{ __('Reading file…') }}</div>
                    <x-form.error name="routineFile" />

                    @if ($routineFile)
                        <button
                            type="button"
                            wire:click="clearFile"
                            class="font-mono text-[11px] text-muted hover:text-ink"
                        >
                            {{ __('Remove file') }}
                        </button>
                    @endif
                </div>

                {{-- Submit --}}
                <div class="flex flex-col gap-3 border-t border-hairline pt-6 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-muted">
                        {{ __('One file covers every programme for this session. Rooms stay Career Office only.') }}
                    </p>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="uploadRoutine,routineFile"
                        class="inline-flex items-center justify-center rounded-lg bg-ink px-5 py-2.5 font-mono text-xs text-paper transition-opacity hover:opacity-90 disabled:opacity-50"
                    >
                        <span wire:loading.remove wire:target="uploadRoutine">{{ __('Publish routine') }}</span>
                        <span wire:loading wire:target="uploadRoutine">{{ __('Publishing…') }}</span>
                    </button>
                </div>
            </form>
        </section>
    @endif

    <section class="space-y-3">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-sm font-semibold text-ink">{{ __('Published routines') }}</h2>
            <a href="{{ route('institute.academic.calendar') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">
                {{ __('Current calendar') }} →
            </a>
        </div>

        <x-ui.data-table
            class="w-full"
            :paginator="$routines"
            :search-placeholder="__('Search session, year, filename…')"
            :empty-title="__('No published routines yet')"
            :empty-description="__('Upload a CSV above for a year and session. You can view or delete routines from this list.')"
        >
            <x-slot:head>
                <x-ui.data-table-th width="28%">{{ __('Session') }}</x-ui.data-table-th>
                <x-ui.data-table-th width="28%">{{ __('Window') }}</x-ui.data-table-th>
                <x-ui.data-table-th width="12%">{{ __('Slots') }}</x-ui.data-table-th>
                <x-ui.data-table-th width="16%">{{ __('Published') }}</x-ui.data-table-th>
                <x-ui.data-table-th align="right" width="16%">{{ __('Actions') }}</x-ui.data-table-th>
            </x-slot:head>

            <x-slot:body>
                @foreach ($routines as $row)
                    <tr class="transition-colors hover:bg-subtle/80" wire:key="routine-{{ $row->id }}">
                        <x-ui.data-table-td>
                            <p class="font-medium text-ink">
                                {{ $row->academicSession?->name ?? __('Session') }} {{ $row->session_year }}
                            </p>
                            @if ($row->original_filename)
                                <p class="mt-0.5 truncate font-mono text-[10px] text-muted">{{ $row->original_filename }}</p>
                            @endif
                        </x-ui.data-table-td>
                        <x-ui.data-table-td muted>
                            <span class="font-mono text-xs">
                                {{ $row->window_starts_on->format('d M Y') }}
                                –
                                {{ $row->window_ends_on->format('d M Y') }}
                            </span>
                        </x-ui.data-table-td>
                        <x-ui.data-table-td muted>
                            <span class="font-mono text-xs tabular-nums">{{ $row->slots_count }}</span>
                        </x-ui.data-table-td>
                        <x-ui.data-table-td muted>
                            <span class="font-mono text-xs">{{ $row->uploaded_at?->format('d M Y H:i') ?? '—' }}</span>
                        </x-ui.data-table-td>
                        <x-ui.data-table-td align="right">
                            <div class="inline-flex flex-nowrap items-center justify-end gap-1">
                                <x-ui.data-table-action
                                    as="a"
                                    href="{{ route('institute.academic.class-routine.show', $row) }}"
                                    wire:navigate
                                >{{ __('View') }}</x-ui.data-table-action>
                                <x-ui.data-table-action
                                    wire:click="deleteRoutine({{ $row->id }})"
                                    wire:confirm="{{ __('Delete this class routine? This cannot be undone.') }}"
                                >{{ __('Delete') }}</x-ui.data-table-action>
                            </div>
                        </x-ui.data-table-td>
                    </tr>
                @endforeach
            </x-slot:body>
        </x-ui.data-table>
    </section>
</div>
