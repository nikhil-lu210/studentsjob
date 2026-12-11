<div class="mx-auto w-full max-w-6xl space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Academic calendar') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
                {{ __('Weekly view of the class routine for the current teaching session.') }}
            </p>
        </div>
        <a
            href="{{ route('institute.academic.class-routine') }}"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] text-ink transition-colors hover:border-ink"
        >
            {{ __('Manage Class Routine') }}
        </a>
    </div>

    @if ($current['status'] === 'no_sessions')
        <section class="rounded-xl border border-hairline bg-paper p-6">
            <p class="text-sm text-muted">
                {{ __('No academic sessions configured yet.') }}
                <a href="{{ route('institute.academic.courses') }}" wire:navigate class="font-medium text-ink underline decoration-hairline underline-offset-2">{{ __('Sessions & Programs') }}</a>
            </p>
        </section>
    @elseif ($current['status'] === 'break')
        <section class="rounded-xl border border-hairline bg-paper p-6 space-y-2">
            <h2 class="text-base font-semibold text-ink">{{ __('Break period') }}</h2>
            <p class="text-sm text-muted">
                {{ __('There is no teaching session in progress today, so there is no class routine to show on the calendar.') }}
            </p>
        </section>
    @else
        <section class="rounded-xl border border-hairline bg-paper p-5 sm:p-6 space-y-4">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Current session') }}</p>
                    <h2 class="text-lg font-semibold text-ink">
                        {{ $current['session']->name }} {{ $current['session_year'] }}
                    </h2>
                    <p class="mt-1 font-mono text-xs text-muted">
                        {{ $current['window']['starts_on'] }} → {{ $current['window']['ends_on'] }}
                    </p>
                </div>
                @if ($current['routine'])
                    <p class="font-mono text-[11px] text-muted">
                        {{ __(':count class slots published', ['count' => $current['routine']->slots->count()]) }}
                    </p>
                @endif
            </div>

            @if (! $current['routine'])
                <div class="rounded-lg border border-dashed border-hairline bg-subtle/40 px-4 py-8 text-center">
                    <p class="text-sm text-muted">{{ __('No class routine published for this session yet.') }}</p>
                    <a
                        href="{{ route('institute.academic.class-routine') }}"
                        wire:navigate
                        class="mt-3 inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper"
                    >
                        {{ __('Upload Class Routine') }}
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <div class="min-w-[720px] grid grid-cols-7 gap-2">
                        @foreach ($days as $day)
                            <div class="min-h-[12rem] rounded-lg border border-hairline bg-subtle/30 p-2">
                                <p class="mb-2 font-mono text-[10px] uppercase tracking-wider text-muted">{{ __($day) }}</p>
                                <ul class="space-y-2">
                                    @forelse ($slotsByDay[$day] as $slot)
                                        <li class="rounded-md border border-hairline bg-paper px-2 py-1.5 text-xs">
                                            <p class="font-mono text-[10px] text-muted">
                                                {{ \Illuminate\Support\Str::substr((string) $slot->start_time, 0, 5) }}
                                                –
                                                {{ \Illuminate\Support\Str::substr((string) $slot->end_time, 0, 5) }}
                                            </p>
                                            <p class="mt-0.5 font-medium text-ink">
                                                {{ $slot->course_title ?: ($slot->course_code ?: __('Class')) }}
                                            </p>
                                            @if ($slot->course_code && $slot->course_title)
                                                <p class="text-[10px] text-muted">{{ $slot->course_code }}</p>
                                            @endif
                                        </li>
                                    @empty
                                        <li class="text-[11px] text-muted">{{ __('—') }}</li>
                                    @endforelse
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
                <p class="text-xs text-muted">
                    {{ __('Room/location is stored for Career Office use; employers never see it from this routine.') }}
                </p>
            @endif
        </section>
    @endif
</div>
