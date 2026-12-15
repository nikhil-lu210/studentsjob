<div class="mx-auto w-full max-w-7xl space-y-5">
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
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Career office registered on the platform.') }}</p>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <x-ui.card class="lg:col-span-2">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Domain') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $institution->domain ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Career office') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $institution->support_email ?: '—' }}</dd>
                </div>
            </dl>
        </x-ui.card>
        <button
            type="button"
            wire:click="$set('statsOpen', true)"
            class="rounded-2xl border border-hairline bg-paper p-4 text-left shadow-soft transition-colors hover:border-ink sm:p-5"
        >
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Students') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ (int) $institution->students_count }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Open the cohort stats') }}</p>
        </button>
    </div>

    @if ($cohort)
        <x-portal.modal wire:model="statsOpen" :title="$institution->name" maxWidth="max-w-3xl">
            @include('livewire.admin.partials.institution-student-stats', ['stats' => $cohort])
        </x-portal.modal>
    @endif
</div>
