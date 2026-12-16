<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="min-w-0">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Dashboard') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Institutes, students, employers, vacancies, and applications across the platform.') }}</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('admin.institutes') }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Institutes') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $institutionCount }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __(':count active', ['count' => $activeInstitutionCount]) }}</p>
        </a>
        <a href="{{ route('admin.students') }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Students') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $studentCount }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __(':count alumni', ['count' => $alumniCount]) }}</p>
        </a>
        <a href="{{ route('admin.employers', ['filter' => 'all']) }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Employers') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $employerTotal }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __(':count waiting', ['count' => $pendingEmployerCount]) }}</p>
        </a>
        <a href="{{ route('admin.jobs', ['filter' => 'all']) }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Vacancies') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $jobTotal }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __(':count active', ['count' => collect($jobCounts)->firstWhere('label', __('Active'))['value'] ?? 0]) }}</p>
        </a>
    </div>

    <x-ui.card class="space-y-4">
        <div>
            <h2 class="text-sm font-semibold text-ink">{{ __('Applications') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __(':count sent across every campus. The boxes are the current outcome of each one.', ['count' => $applicationStats['applied']]) }}</p>
        </div>
        <div class="grid gap-3" style="grid-template-columns: repeat(auto-fit, minmax(9rem, 1fr));">
            @foreach ($applicationStats['outcomes'] as $item)
                <div class="rounded-xl border border-hairline px-3 py-3">
                    <p class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-wider text-muted">
                        <span class="inline-block h-2 w-2 rounded-full" style="background: {{ $item['color'] }}"></span>
                        {{ $item['label'] }}
                    </p>
                    <p class="mt-1 text-xl font-semibold text-ink">{{ $item['value'] }}</p>
                </div>
            @endforeach
        </div>
        @include('livewire.admin.partials.institution-student-stats', ['stats' => $applicationStats, 'section' => 'chart'])
    </x-ui.card>

    <div class="grid gap-4 lg:grid-cols-2">
        <x-ui.card>
            <h2 class="text-sm font-semibold text-ink">{{ __('Vacancies') }}</h2>
            <div class="mt-4 space-y-3">
                @foreach ($jobCounts as $item)
                    @php $width = $jobTotal > 0 ? round($item['value'] / $jobTotal * 100) : 0; @endphp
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

        <x-ui.card>
            <h2 class="text-sm font-semibold text-ink">{{ __('Employers') }}</h2>
            <div class="mt-4 space-y-3">
                @foreach ($employerCounts as $item)
                    @php $width = $employerTotal > 0 ? round($item['value'] / $employerTotal * 100) : 0; @endphp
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
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-sm font-semibold text-ink">{{ __('Employers waiting for approval') }}</h2>
            <a href="{{ route('admin.employers', ['filter' => 'pending']) }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('Review all') }}</a>
        </div>
        @if ($pendingEmployers->isEmpty())
            <p class="mt-3 text-sm text-muted">{{ __('No employers are waiting.') }}</p>
        @else
            <ul class="mt-4 divide-y divide-hairline">
                @foreach ($pendingEmployers as $employer)
                    <li class="flex items-center justify-between gap-3 py-3" wire:key="pending-employer-{{ $employer->id }}">
                        <div class="min-w-0">
                            <x-ui.entity-link :href="route('admin.employers.show', $employer)" class="truncate text-sm font-medium">{{ $employer->company_name }}</x-ui.entity-link>
                            <p class="mt-0.5 truncate text-xs text-muted">{{ $employer->user?->email }}</p>
                        </div>
                        <a href="{{ route('admin.employers.show', $employer) }}" wire:navigate class="shrink-0 font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2">{{ __('Review') }}</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>
</div>
