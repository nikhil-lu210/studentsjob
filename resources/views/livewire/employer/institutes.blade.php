@php
    $showVault = in_array($filter, ['kyb', 'all'], true);
@endphp

<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="min-w-0">
        <span class="font-mono text-xs uppercase tracking-wider text-muted">{{ __('Institutional trust & compliance') }}</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-ink">
            @if ($filter === 'kyb')
                {{ __('KYB & sponsor vault') }}
            @else
                {{ __('Partner academic network') }}
            @endif
        </h1>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div @class(['lg:col-span-7' => $showVault, 'lg:col-span-12' => ! $showVault])>
            <div class="mb-3 flex items-center justify-between gap-2">
                <p class="font-mono text-xs uppercase text-ink">{{ __('Connected institute career offices') }}</p>
                <x-ui.badge tone="subtle">{{ $approvedCount }} {{ __('approved') }}</x-ui.badge>
            </div>

            <x-ui.data-table
                class="w-full"
                :paginator="$institutes"
                :search-placeholder="__('Search institute name or node ID…')"
                :empty-title="__('No institutes found')"
                :empty-description="__('Clear search to see all partner career offices.')"
            >
                <x-slot:head>
                    <x-ui.data-table-th width="50%">{{ __('Institute') }}</x-ui.data-table-th>
                    <x-ui.data-table-th width="22%">{{ __('Network') }}</x-ui.data-table-th>
                    <x-ui.data-table-th width="28%">{{ __('Access') }}</x-ui.data-table-th>
                </x-slot:head>

                <x-slot:body>
                    @foreach ($institutes as $institute)
                        <tr class="transition-colors hover:bg-subtle" wire:key="institute-{{ $institute['id'] }}">
                            <x-ui.data-table-td>
                                <p class="truncate font-medium text-ink">{{ $institute['name'] }}</p>
                                <p class="mt-0.5 font-mono text-[11px] text-muted">{{ $institute['id'] }}</p>
                            </x-ui.data-table-td>
                            <x-ui.data-table-td muted>
                                <span class="text-xs">
                                    {{ number_format($institute['students']) }} {{ __('students') }}
                                    <span class="opacity-40">·</span>
                                    {{ $institute['employers'] }} {{ __('employers') }}
                                </span>
                            </x-ui.data-table-td>
                            <x-ui.data-table-td>
                                <x-ui.badge :tone="$institute['status'] === 'active' ? 'ink' : 'subtle'">
                                    {{ $institute['status'] === 'active' ? __('Full access') : strtoupper($institute['status']) }}
                                </x-ui.badge>
                            </x-ui.data-table-td>
                        </tr>
                    @endforeach
                </x-slot:body>
            </x-ui.data-table>
        </div>

        @if ($showVault)
            <div class="lg:col-span-5">
                <x-ui.card :padding="false" class="overflow-hidden">
                    <div class="flex items-center justify-between bg-ink px-6 py-4 text-paper">
                        <span class="font-mono text-xs">{{ __('Employer KYB & sponsor vault') }}</span>
                        <span class="font-mono text-[10px] text-neutral-300">{{ __('Verified') }}</span>
                    </div>

                    <div class="space-y-4 p-6 text-xs">
                        <div class="space-y-1 rounded-xl border border-hairline bg-subtle p-3.5">
                            <span class="font-mono text-[10px] uppercase text-muted">{{ __('Registered entity') }}</span>
                            <p class="font-semibold text-ink">{{ $org['name'] ?? __('Organization') }}</p>
                            <p class="font-mono text-[11px] text-muted">{{ __('Status') }}: {{ strtoupper($org['status'] ?? 'pending') }}</p>
                        </div>

                        <div class="space-y-1 rounded-xl border border-hairline bg-subtle p-3.5">
                            <span class="font-mono text-[10px] uppercase text-muted">{{ __('KYB accreditation') }}</span>
                            <p class="font-semibold text-ink">{{ $org['kyb'] ?? __('In review') }}</p>
                            <p class="text-muted">{{ __('Active job postings') }}: {{ $org['jobs'] ?? 0 }}</p>
                        </div>

                        <div class="flex items-center justify-between gap-2 rounded-xl border border-hairline bg-subtle p-3.5 font-mono text-[11px]">
                            <span class="truncate text-ink">HASH: {{ $org['id'] ?? 'ORG-000' }}-SJW-2026</span>
                            <button type="button" class="shrink-0 rounded-lg border border-hairline bg-paper px-2.5 py-1 hover:border-ink">
                                {{ __('Copy') }}
                            </button>
                        </div>

                        <button
                            type="button"
                            wire:click="openDrawer('{{ $org['id'] ?? 'ORG-01' }}')"
                            class="w-full rounded-xl border border-hairline py-2.5 font-mono text-xs hover:border-ink"
                        >
                            {{ __('View audit trail') }}
                        </button>
                    </div>
                </x-ui.card>
            </div>
        @endif
    </div>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Compliance audit trail') }}" width="max-w-lg">
        <p class="text-xs leading-relaxed text-muted">
            {{ __('KYB vault documents and sponsor accreditation history will appear here once document storage is connected.') }}
        </p>
        <div class="mt-4 rounded-xl border border-hairline bg-subtle p-3.5 font-mono text-[11px] text-ink">
            {{ __('Entity') }}: {{ $org['name'] ?? '—' }} · {{ strtoupper($org['kyb'] ?? 'pending') }}
        </div>
    </x-portal.drawer>
</div>