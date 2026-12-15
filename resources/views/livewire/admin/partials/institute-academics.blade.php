<div class="space-y-4">
    <x-ui.card>
        <h2 class="text-sm font-semibold text-ink">{{ __('Students by programme') }}</h2>
        @if ($programs->isEmpty())
            <p class="mt-3 text-sm text-muted">{{ __('No programmes are set up for this campus.') }}</p>
        @else
            @php $barTotal = max(1, $programs->sum('students_count')); @endphp
            <div class="mt-4 space-y-3">
                @foreach ($programs as $program)
                    <div>
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="min-w-0 truncate text-ink">{{ $program->name }}</span>
                            <span class="font-mono text-muted">{{ (int) $program->students_count }}</span>
                        </div>
                        <div class="mt-1 h-2 overflow-hidden rounded-full bg-subtle">
                            <div class="h-2 rounded-full bg-ink" style="width: {{ round($program->students_count / $barTotal * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-ui.card>

    <x-ui.card :padding="false">
        <div class="border-b border-hairline px-5 py-4 sm:px-6">
            <h2 class="text-sm font-semibold text-ink">{{ __('Programmes') }}</h2>
        </div>
        @if ($programs->isEmpty())
            <p class="px-5 py-8 text-sm text-muted sm:px-6">{{ __('No programmes yet.') }}</p>
        @else
            <ul class="divide-y divide-hairline">
                @foreach ($programs as $program)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3 sm:px-6">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-ink">{{ $program->name }}</p>
                            <p class="mt-0.5 text-xs text-muted">{{ $program->degreeType?->name ?: __('Degree not set') }} · {{ (int) $program->teaching_semester_count }} {{ __('teaching semesters') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs text-muted">{{ (int) $program->students_count }} {{ __('students') }}</span>
                            <x-ui.badge :tone="$program->is_active ? 'ink' : 'subtle'">{{ $program->is_active ? __('Active') : __('Inactive') }}</x-ui.badge>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>

    <x-ui.card :padding="false">
        <div class="border-b border-hairline px-5 py-4 sm:px-6">
            <h2 class="text-sm font-semibold text-ink">{{ __('Academic sessions') }}</h2>
        </div>
        @if ($sessions->isEmpty())
            <p class="px-5 py-8 text-sm text-muted sm:px-6">{{ __('No sessions yet.') }}</p>
        @else
            <ul class="divide-y divide-hairline">
                @foreach ($sessions as $session)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3 sm:px-6">
                        <div>
                            <p class="text-sm font-medium text-ink">{{ $session->name }}</p>
                            <p class="mt-0.5 text-xs text-muted">{{ \Carbon\Carbon::create(null, $session->start_month, 1)->format('M') }} – {{ \Carbon\Carbon::create(null, $session->end_month, 1)->format('M') }}</p>
                        </div>
                        <x-ui.badge :tone="$session->is_teaching ? 'ink' : 'subtle'">{{ $session->is_teaching ? __('Teaching') : __('Break') }}</x-ui.badge>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>
</div>
