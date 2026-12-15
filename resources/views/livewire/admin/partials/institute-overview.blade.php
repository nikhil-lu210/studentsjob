<div class="space-y-5">
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <button type="button" wire:click="showTab('students')" class="rounded-2xl border border-hairline bg-paper p-4 text-left shadow-soft hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Students') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $cohort['students'] }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Open the student list') }}</p>
        </button>
        <button type="button" wire:click="showTab('employers')" class="rounded-2xl border border-hairline bg-paper p-4 text-left shadow-soft hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Partners') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $partnerCount }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Accepted collaborations') }}</p>
        </button>
        <button type="button" wire:click="showTab('openings')" class="rounded-2xl border border-hairline bg-paper p-4 text-left shadow-soft hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Office openings') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $openingCount }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Posted by this career office') }}</p>
        </button>
        <div class="rounded-2xl border border-hairline bg-paper p-4 shadow-soft sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Applications') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $cohort['applied'] }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Sent by this campus') }}</p>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <x-ui.card>
            <h2 class="text-sm font-semibold text-ink">{{ __('Campus') }}</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Domain') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $institution->domain ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Career office') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $institution->support_email ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Desk name') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $institution->support_label ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Status') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $institution->is_active ? __('Active') : __('Inactive') }}</dd>
                </div>
            </dl>
        </x-ui.card>
        <x-ui.card>
            <h2 class="text-sm font-semibold text-ink">{{ __('Career office staff') }}</h2>
            @if ($officers->isEmpty())
                <p class="mt-3 text-sm text-muted">{{ __('No career office account is linked to this campus.') }}</p>
            @else
                <ul class="mt-3 divide-y divide-hairline">
                    @foreach ($officers as $officer)
                        <li class="flex items-center justify-between gap-3 py-2">
                            <span class="min-w-0">
                                <span class="block text-sm font-medium text-ink">{{ $officer->name }}</span>
                                <span class="block truncate text-xs text-muted">{{ $officer->email }}</span>
                            </span>
                            @if ($officer->banned_at === null && ! $officer->hasRole(\App\Enums\Role::Superadmin->value))
                                <button type="button" wire:click="openImpersonate({{ $officer->id }})" class="shrink-0 rounded-lg border border-hairline bg-paper px-3 py-2 font-mono text-[11px] text-ink hover:border-ink">{{ __('Login as :name', ['name' => $officer->name]) }}</button>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-ui.card>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <x-ui.card>
            <h2 class="text-sm font-semibold text-ink">{{ __('Application outcomes') }}</h2>
            <p class="mt-1 text-xs text-muted">{{ __('These add up to :count applications.', ['count' => $cohort['applied']]) }}</p>
            <div class="mt-4 space-y-3">
                @foreach ($cohort['outcomes'] as $item)
                    @php $width = $cohort['applied'] > 0 ? round($item['value'] / $cohort['applied'] * 100) : 0; @endphp
                    <div>
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="inline-flex items-center gap-2 text-ink">
                                <span class="inline-block h-2 w-2 rounded-full" style="background: {{ $item['color'] }}"></span>
                                {{ $item['label'] }}
                            </span>
                            <span class="font-mono text-muted">{{ $item['value'] }}</span>
                        </div>
                        <div class="mt-1 h-2 overflow-hidden rounded-full bg-subtle">
                            <div class="h-2 rounded-full" style="width: {{ $width }}%; background: {{ $item['color'] }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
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
                    <div>
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="inline-flex items-center gap-2 text-ink">
                                <span class="inline-block h-2 w-2 rounded-full" style="background: {{ $item['color'] }}"></span>
                                {{ $item['label'] }}
                            </span>
                            <span class="font-mono text-muted">{{ $item['value'] }}</span>
                        </div>
                        <div class="mt-1 h-2 overflow-hidden rounded-full bg-subtle">
                            <div class="h-2 rounded-full" style="width: {{ $width }}%; background: {{ $item['color'] }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>

    <x-ui.card>
        @include('livewire.admin.partials.institution-student-stats', ['stats' => $cohort, 'section' => 'chart'])
    </x-ui.card>
</div>
