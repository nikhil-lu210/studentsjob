<div class="max-w-7xl mx-auto space-y-6">
    @if ($pendingActivation)
        <x-ui.card class="space-y-3 border-amber-200 bg-amber-50/80">
            <div class="inline-flex items-center gap-2 font-mono text-[11px] text-amber-900">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-700"></span>
                <span>{{ __('WAITING FOR SUPER ADMIN ACTIVATION') }}</span>
            </div>
            <h2 class="text-xl font-semibold tracking-tight text-ink">{{ $institution?->name ?? __('Your institution') }}</h2>
            <p class="text-sm text-amber-950 max-w-2xl leading-relaxed">
                {{ __('Your institution is registered. A Super Admin still needs to activate it. Students cannot sign up with your email domain until then.') }}
            </p>
        </x-ui.card>
    @endif

    <div class="space-y-1.5">
        <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-ink">{{ __('Dashboard') }}</h1>
        <p class="text-sm text-muted max-w-2xl">{{ __('Students, partners, vacancies, and applications for :campus.', ['campus' => $institution?->name ?? __('your campus')]) }}</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <a href="{{ route('institute.approvals.students') }}" wire:navigate>
            <x-ui.stat :label="__('Pending student documents')" :value="(string) $counts['students']" :hint="__('Approve identity before applying')" />
        </a>
        <a href="{{ route('institute.approvals.employers') }}" wire:navigate>
            <x-ui.stat :label="__('Employer collaborations')" :value="(string) $counts['employers']" :hint="__('Pending partnership requests')" />
        </a>
        <a href="{{ route('institute.approvals.internships') }}" wire:navigate>
            <x-ui.stat :label="__('Internship confirmations')" :value="(string) $counts['internships']" :hint="__('Matches awaiting your sign-off')" />
        </a>
        <a href="{{ route('institute.approvals.reported') }}" wire:navigate>
            <x-ui.stat :label="__('Reported listings')" :value="(string) $counts['reported']" :hint="__('Student-flagged jobs from partners')" />
        </a>
    </div>

    @if ($cohort)
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('institute.students') }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Students') }}</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $cohort['students'] }}</p>
                <p class="mt-1 font-mono text-[11px] text-muted">{{ __(':count alumni', ['count' => $cohort['alumni']]) }}</p>
            </a>
            <a href="{{ route('institute.employers') }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Partners') }}</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ collect($partnerCounts)->firstWhere('label', __('Accepted'))['value'] ?? 0 }}</p>
                <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Accepted collaborations') }}</p>
            </a>
            <a href="{{ route('institute.vacancies', ['filter' => 'all']) }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Vacancies') }}</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ collect($vacancyCounts)->sum('value') }}</p>
                <p class="mt-1 font-mono text-[11px] text-muted">{{ __(':count active', ['count' => collect($vacancyCounts)->firstWhere('label', __('Active'))['value'] ?? 0]) }}</p>
            </a>
            <a href="{{ route('institute.applications') }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Applications') }}</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $cohort['applied'] }}</p>
                <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Sent by this campus') }}</p>
            </a>
        </div>

        <x-ui.card class="space-y-4">
            <div>
                <h2 class="text-sm font-semibold text-ink">{{ __('Applications') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __(':count sent by students on this campus. The boxes are the current outcome of each one.', ['count' => $cohort['applied']]) }}</p>
            </div>
            <div class="grid gap-3" style="grid-template-columns: repeat(auto-fit, minmax(9rem, 1fr));">
                @foreach ($cohort['outcomes'] as $item)
                    <a href="{{ route('institute.applications', ['filter' => $item['key']]) }}" wire:navigate class="rounded-xl border border-hairline px-3 py-3 hover:border-ink">
                        <p class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-wider text-muted">
                            <span class="inline-block h-2 w-2 rounded-full" style="background: {{ $item['color'] }}"></span>
                            {{ $item['label'] }}
                        </p>
                        <p class="mt-1 text-xl font-semibold text-ink">{{ $item['value'] }}</p>
                    </a>
                @endforeach
            </div>
            @include('livewire.admin.partials.institution-student-stats', ['stats' => $cohort, 'section' => 'chart'])
        </x-ui.card>

        <div class="grid gap-4 lg:grid-cols-2">
            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Students') }}</h2>
                <p class="mt-1 text-xs text-muted">{{ __('These add up to :count students.', ['count' => $cohort['students']]) }}</p>
                <div class="mt-4 space-y-3">
                    @foreach ([
                        ['label' => __('Running'), 'value' => $cohort['running'], 'color' => '#2563eb'],
                        ['label' => __('Final semester'), 'value' => $cohort['final_semester'], 'color' => '#7c3aed'],
                        ['label' => __('Alumni'), 'value' => $cohort['alumni'], 'color' => '#16a34a'],
                        ['label' => __('Semester not set'), 'value' => $cohort['other'], 'color' => '#d97706'],
                    ] as $item)
                        @php $width = $cohort['students'] > 0 ? round($item['value'] / $cohort['students'] * 100) : 0; @endphp
                        <a href="{{ route('institute.students') }}" wire:navigate class="block rounded-xl border border-transparent px-1 py-1 hover:border-hairline">
                            <span class="flex items-center justify-between gap-3 text-sm">
                                <span class="inline-flex items-center gap-2 text-ink">
                                    <span class="inline-block h-2 w-2 rounded-full" style="background: {{ $item['color'] }}"></span>
                                    {{ $item['label'] }}
                                </span>
                                <span class="font-mono text-muted">{{ $item['value'] }}</span>
                            </span>
                            <span class="mt-1 block h-2 overflow-hidden rounded-full bg-subtle">
                                <span class="block h-full rounded-full" style="width: {{ $width }}%; background: {{ $item['color'] }}"></span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Vacancies') }}</h2>
                <div class="mt-4 space-y-3">
                    @foreach ($vacancyCounts as $item)
                        @php $total = collect($vacancyCounts)->sum('value'); $width = $total > 0 ? round($item['value'] / $total * 100) : 0; @endphp
                        <a href="{{ $item['url'] }}" wire:navigate class="block rounded-xl border border-transparent px-1 py-1 hover:border-hairline">
                            <span class="flex items-center justify-between gap-3 text-sm">
                                <span class="text-ink">{{ $item['label'] }}</span>
                                <span class="font-mono text-muted">{{ $item['value'] }}</span>
                            </span>
                            <span class="mt-1 block h-2 overflow-hidden rounded-full bg-subtle">
                                <span class="block h-full rounded-full bg-ink" style="width: {{ $width }}%"></span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </x-ui.card>
        </div>

        <x-ui.card>
            <h2 class="text-sm font-semibold text-ink">{{ __('Partners') }}</h2>
            <div class="mt-4 space-y-3">
                @foreach ($partnerCounts as $item)
                    @php $total = collect($partnerCounts)->sum('value'); $width = $total > 0 ? round($item['value'] / $total * 100) : 0; @endphp
                    @if ($item['url'])
                        <a href="{{ $item['url'] }}" wire:navigate class="block rounded-xl border border-transparent px-1 py-1 hover:border-hairline">
                    @else
                        <div class="px-1 py-1">
                    @endif
                        <span class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-ink">{{ $item['label'] }}</span>
                            <span class="font-mono text-muted">{{ $item['value'] }}</span>
                        </span>
                        <span class="mt-1 block h-2 overflow-hidden rounded-full bg-subtle">
                            <span class="block h-full rounded-full bg-ink" style="width: {{ $width }}%"></span>
                        </span>
                    @if ($item['url'])
                        </a>
                    @else
                        </div>
                    @endif
                @endforeach
            </div>
        </x-ui.card>
    @endif
</div>