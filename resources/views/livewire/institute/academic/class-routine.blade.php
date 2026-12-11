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
                                {{ __('Header: day, start_time, end_time, course_code, course_title, location') }}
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

    @if ($recent->isNotEmpty())
        <section class="space-y-3">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-ink">{{ __('Recent publishes') }}</h2>
                <a href="{{ route('institute.academic.calendar') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">
                    {{ __('Calendar') }} →
                </a>
            </div>
            <ul class="divide-y divide-hairline overflow-hidden rounded-2xl border border-hairline bg-paper">
                @foreach ($recent as $row)
                    <li class="flex flex-col gap-1 px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between" wire:key="recent-{{ $row->id }}">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-ink">
                                {{ $row->academicSession?->name }} {{ $row->session_year }}
                            </p>
                            <p class="mt-0.5 font-mono text-[11px] text-muted">
                                {{ Carbon\Carbon::parse($row->window_starts_on)->format('M j') }}
                                –
                                {{ Carbon\Carbon::parse($row->window_ends_on)->format('M j, Y') }}
                            </p>
                        </div>
                        <div class="shrink-0 text-left sm:text-right">
                            <p class="font-mono text-[11px] tabular-nums text-ink">{{ __(':n slots', ['n' => $row->slots_count]) }}</p>
                            <p class="font-mono text-[10px] text-muted">{{ $row->uploaded_at?->diffForHumans() }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
