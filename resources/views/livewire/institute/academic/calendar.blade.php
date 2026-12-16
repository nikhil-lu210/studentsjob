@php
    $dayNames = [
        'Mon' => __('Monday'),
        'Tue' => __('Tuesday'),
        'Wed' => __('Wednesday'),
        'Thu' => __('Thursday'),
        'Fri' => __('Friday'),
        'Sat' => __('Saturday'),
        'Sun' => __('Sunday'),
    ];
@endphp

<div class="mx-auto w-full max-w-6xl space-y-6">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0 space-y-1.5">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Academic calendar') }}</h1>
            <p class="max-w-xl text-sm leading-relaxed text-muted">
                {{ __('See this session’s published class timetable at a glance. Upload or replace files on Class Routine.') }}
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a
                href="{{ route('institute.academic.class-routine') }}"
                wire:navigate
                class="inline-flex items-center justify-center rounded-lg bg-ink px-3.5 py-2.5 font-mono text-[11px] text-paper transition-opacity hover:opacity-90"
            >
                {{ __('Upload / replace routine') }}
            </a>
            <a
                href="{{ route('institute.academic.courses') }}"
                wire:navigate
                class="inline-flex items-center justify-center rounded-lg border border-hairline px-3.5 py-2.5 font-mono text-[11px] text-ink transition-colors hover:border-ink"
            >
                {{ __('Sessions') }}
            </a>
        </div>
    </header>

    @if ($current['status'] === 'no_sessions')
        <section class="rounded-2xl border border-dashed border-hairline bg-paper px-6 py-12 text-center">
            <p class="text-base font-medium text-ink">{{ __('Set up sessions first') }}</p>
            <p class="mx-auto mt-2 max-w-md text-sm text-muted">
                {{ __('Add Winter, Spring, or other teaching sessions with month ranges, then publish a class routine.') }}
            </p>
            <a
                href="{{ route('institute.academic.courses') }}"
                wire:navigate
                class="mt-5 inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper"
            >
                {{ __('Go to Sessions & Programs') }}
            </a>
        </section>
    @elseif ($current['status'] === 'break')
        <section class="rounded-2xl border border-hairline bg-paper px-6 py-10 text-center sm:px-10">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Today') }}</p>
            <p class="mt-1 text-lg font-semibold text-ink">{{ __('Break / non-teaching period') }}</p>
            <p class="mx-auto mt-2 max-w-md text-sm text-muted">
                {{ __('No teaching session is active right now, so there is nothing to show on the weekly timetable.') }}
            </p>
            <a
                href="{{ route('institute.academic.class-routine') }}"
                wire:navigate
                class="mt-5 inline-flex rounded-lg border border-hairline px-4 py-2.5 font-mono text-xs text-ink hover:border-ink"
            >
                {{ __('Prepare next session’s routine') }}
            </a>
        </section>
    @else
        {{-- Session summary --}}
        <section class="rounded-2xl border border-hairline bg-paper p-5 sm:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full bg-ink px-2.5 py-0.5 font-mono text-[10px] uppercase tracking-wider text-paper">
                            {{ __('Current') }}
                        </span>
                        @if ($todayKey)
                            <span class="font-mono text-[11px] text-muted">{{ __('Today is :day', ['day' => $dayNames[$todayKey] ?? $todayKey]) }}</span>
                        @endif
                    </div>
                    <h2 class="mt-2 text-xl font-semibold tracking-tight text-ink">
                        {{ $current['session']->name }} {{ $current['session_year'] }}
                    </h2>
                    <p class="mt-1 text-sm text-muted">{{ $windowLabel }}</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <div class="rounded-xl bg-subtle/70 px-4 py-3 text-center min-w-[5.5rem]">
                        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Classes') }}</p>
                        <p class="mt-0.5 text-lg font-semibold tabular-nums text-ink">{{ $totalSlots }}</p>
                    </div>
                    <div class="rounded-xl bg-subtle/70 px-4 py-3 text-center min-w-[5.5rem]">
                        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Status') }}</p>
                        <p class="mt-0.5 text-sm font-semibold text-ink">
                            {{ $current['routine'] ? __('Published') : __('Missing') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        @if (! $current['routine'])
            <section class="rounded-2xl border border-dashed border-hairline bg-subtle/30 px-6 py-12 text-center">
                <p class="text-base font-medium text-ink">{{ __('No routine for this session yet') }}</p>
                <p class="mx-auto mt-2 max-w-md text-sm text-muted">
                    {{ __('Publish a CSV for :session :year to fill this calendar.', [
                        'session' => $current['session']->name,
                        'year' => $current['session_year'],
                    ]) }}
                </p>
                <a
                    href="{{ route('institute.academic.class-routine') }}"
                    wire:navigate
                    class="mt-5 inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper"
                >
                    {{ __('Upload Class Routine') }}
                </a>
            </section>
        @else
            {{-- Day filter --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Filter by day') }}</p>
                <div class="flex gap-1 overflow-x-auto pb-1">
                    <button
                        type="button"
                        wire:click="setFocusDay('all')"
                        @class([
                            'shrink-0 rounded-full px-3 py-1.5 font-mono text-[11px] transition-colors',
                            'bg-ink text-paper' => $focusDay === 'all',
                            'bg-subtle text-muted hover:text-ink' => $focusDay !== 'all',
                        ])
                    >
                        {{ __('All') }}
                        <span class="tabular-nums opacity-70">({{ $totalSlots }})</span>
                    </button>
                    @foreach ($days as $day)
                        <button
                            type="button"
                            wire:click="setFocusDay('{{ $day }}')"
                            @class([
                                'shrink-0 rounded-full px-3 py-1.5 font-mono text-[11px] transition-colors',
                                'bg-ink text-paper' => $focusDay === $day,
                                'bg-subtle text-muted hover:text-ink' => $focusDay !== $day,
                                'ring-1 ring-ink/30' => $day === $todayKey && $focusDay !== $day,
                            ])
                        >
                            {{ __($day) }}
                            <span class="tabular-nums opacity-70">({{ $counts[$day] }})</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Timetable --}}
            <div @class([
                'grid gap-3',
                'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4' => $focusDay === 'all',
                'grid-cols-1' => $focusDay !== 'all',
            ])>
                @foreach ($visibleDays as $day)
                    <section
                        wire:key="day-{{ $day }}"
                        @class([
                            'flex flex-col rounded-2xl border bg-paper overflow-hidden',
                            'border-ink shadow-soft' => $day === $todayKey,
                            'border-hairline' => $day !== $todayKey,
                        ])
                    >
                        <header @class([
                            'flex items-center justify-between gap-2 border-b border-hairline px-3.5 py-2.5',
                            'bg-ink text-paper' => $day === $todayKey,
                            'bg-subtle/50' => $day !== $todayKey,
                        ])>
                            <div>
                                <p class="font-mono text-[10px] uppercase tracking-wider opacity-70">{{ __($day) }}</p>
                                <p class="text-sm font-semibold">{{ $dayNames[$day] }}</p>
                            </div>
                            <span @class([
                                'rounded-full px-2 py-0.5 font-mono text-[10px] tabular-nums',
                                'bg-paper/15' => $day === $todayKey,
                                'bg-paper text-muted' => $day !== $todayKey,
                            ])>
                                {{ $counts[$day] }}
                            </span>
                        </header>

                        <ul class="flex-1 space-y-2 p-3">
                            @forelse ($slotsByDay[$day] as $slot)
                                <li class="rounded-xl border border-hairline bg-subtle/20 px-3 py-2.5 transition-colors hover:bg-subtle/50">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="font-mono text-[11px] font-medium tabular-nums text-ink">
                                            {{ \Illuminate\Support\Str::substr((string) $slot->start_time, 0, 5) }}
                                            <span class="text-muted">–</span>
                                            {{ \Illuminate\Support\Str::substr((string) $slot->end_time, 0, 5) }}
                                        </p>
                                        @if ($slot->subject_code)
                                            <span class="shrink-0 rounded-md bg-paper px-1.5 py-0.5 font-mono text-[10px] text-muted">
                                                {{ $slot->subject_code }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-sm font-medium leading-snug text-ink">
                                        {{ $slot->displayTitle() }}
                                    </p>
                                    <p class="mt-1 font-mono text-[10px] text-muted">
                                        {{ $slot->degreeType?->name }}
                                        @if ($slot->program)
                                            · {{ $slot->program->name }}
                                        @endif
                                        @if ($slot->semester_number)
                                            · {{ __('Sem :n', ['n' => $slot->semester_number]) }}
                                        @endif
                                    </p>
                                    @if ($slot->location)
                                        <p class="mt-1 font-mono text-[10px] text-muted">{{ $slot->location }}</p>
                                    @endif
                                </li>
                            @empty
                                <li class="flex flex-1 items-center justify-center py-8 text-sm text-muted">
                                    {{ __('No classes') }}
                                </li>
                            @endforelse
                        </ul>
                    </section>
                @endforeach
            </div>

            <p class="text-xs text-muted">
                {{ __('Locations are visible here for Career Office only — employers never see room details from this routine.') }}
            </p>
        @endif
    @endif
</div>
