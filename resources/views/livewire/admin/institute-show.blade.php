<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ route('admin.institutes') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('← All institutes') }}</a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $institution->name }}</h1>
                @if ($institution->is_active)
                    <x-ui.badge tone="ink">{{ __('Active') }}</x-ui.badge>
                @else
                    <x-ui.badge tone="subtle">{{ __('Inactive') }}</x-ui.badge>
                @endif
            </div>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ $institution->support_label ?: __('Career office') }} · {{ $institution->domain ?: __('No domain') }}</p>
        </div>
        <button
            type="button"
            wire:click="toggleActive"
            class="inline-flex items-center rounded-lg border border-hairline bg-paper px-3 py-2 font-mono text-[11px] text-ink hover:border-ink"
        >{{ $institution->is_active ? __('Deactivate') : __('Activate') }}</button>
    </div>

    <div class="flex flex-wrap gap-1 border-b border-hairline">
        @foreach ([
            'overview' => __('Overview'),
            'students' => __('Students'),
            'employers' => __('Employers'),
            'openings' => __('Openings'),
            'academics' => __('Academics'),
        ] as $key => $label)
            <button
                type="button"
                wire:click="$set('tab', '{{ $key }}')"
                @class([
                    '-mb-px border-b-2 px-3 py-2 text-sm transition-colors',
                    'border-ink font-medium text-ink' => $tab === $key,
                    'border-transparent text-muted hover:text-ink' => $tab !== $key,
                ])
            >{{ $label }}</button>
        @endforeach
    </div>

    @if ($tab === 'overview')
        @include('livewire.admin.partials.institute-overview')
    @elseif ($tab === 'students')
        @include('livewire.admin.partials.institute-students')
    @elseif ($tab === 'employers')
        @include('livewire.admin.partials.institute-employers')
    @elseif ($tab === 'openings')
        @include('livewire.admin.partials.institute-openings')
    @else
        @include('livewire.admin.partials.institute-academics')
    @endif
</div>
