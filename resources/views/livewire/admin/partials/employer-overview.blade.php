<div class="space-y-5">
    <div class="grid gap-3 sm:grid-cols-3">
        <button type="button" wire:click="showTab('institutes')" class="rounded-2xl border border-hairline bg-paper p-4 text-left shadow-soft hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Partners') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $partnerCount }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Accepted campuses') }}</p>
        </button>
        <button type="button" wire:click="showTab('openings')" class="rounded-2xl border border-hairline bg-paper p-4 text-left shadow-soft hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Openings') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $openingCount }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Job posts from this company') }}</p>
        </button>
        <div class="rounded-2xl border border-hairline bg-paper p-4 shadow-soft sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Applications') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $applicationCount }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Sent to this company') }}</p>
        </div>
    </div>

    <x-ui.card>
        <h2 class="text-sm font-semibold text-ink">{{ __('Company') }}</h2>
        <dl class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Registration ID') }}</dt>
                <dd class="mt-1 text-sm text-ink">{{ $employer->registration_id ?: '—' }}</dd>
            </div>
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Phone') }}</dt>
                <dd class="mt-1 text-sm text-ink">{{ $employer->phone ?: '—' }}</dd>
            </div>
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Login') }}</dt>
                <dd class="mt-1 text-sm text-ink">{{ $employer->user?->name ?: '—' }}</dd>
            </div>
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Email') }}</dt>
                <dd class="mt-1 text-sm text-ink">{{ $employer->user?->email ?: '—' }}</dd>
            </div>
        </dl>
        @if ($employer->rejection_reason)
            <p class="mt-4 text-sm text-muted">{{ $employer->rejection_reason }}</p>
        @endif
    </x-ui.card>

    <div class="grid gap-4 lg:grid-cols-3">
        @foreach ([
            __('Campuses') => $collaborationBars,
            __('Openings') => $openingBars,
            __('Applications') => $outcomeBars,
        ] as $heading => $bars)
            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ $heading }}</h2>
                @php $barTotal = max(1, collect($bars)->sum('value')); @endphp
                <div class="mt-4 space-y-3">
                    @foreach ($bars as $item)
                        <div>
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <span class="inline-flex items-center gap-2 text-ink">
                                    <span class="inline-block h-2 w-2 rounded-full" style="background: {{ $item['color'] }}"></span>
                                    {{ $item['label'] }}
                                </span>
                                <span class="font-mono text-muted">{{ $item['value'] }}</span>
                            </div>
                            <div class="mt-1 h-2 overflow-hidden rounded-full bg-subtle">
                                <div class="h-2 rounded-full" style="width: {{ round($item['value'] / $barTotal * 100) }}%; background: {{ $item['color'] }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        @endforeach
    </div>
</div>
