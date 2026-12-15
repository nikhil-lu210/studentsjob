<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="min-w-0">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Dashboard') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Institutions, students, employers, and job posts on the platform.') }}</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat :label="__('Institutes')" :value="$institutionCount" :hint="__(':count active', ['count' => $activeInstitutionCount])" />
        <x-ui.stat :label="__('Students')" :value="$studentCount" :hint="__('Registered profiles')" />
        <x-ui.stat :label="__('Employers waiting')" :value="$pendingEmployerCount" :hint="__('Need a decision')" />
        <x-ui.stat :label="__('Active jobs')" :value="$liveJobCount" :hint="__('Published listings')" />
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
                        <a href="{{ route('admin.employers', ['filter' => 'pending']) }}" wire:navigate class="shrink-0 font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2">{{ __('Review') }}</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>
</div>
