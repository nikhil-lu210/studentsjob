<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <span class="font-mono text-xs uppercase tracking-wider text-muted">{{ __('Multi-University Infrastructure') }}</span>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ __('All Accredited Institutes') }}</h1>
        </div>
        <button
            type="button"
            wire:click="openModal"
            class="inline-flex shrink-0 items-center justify-center rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper shadow-soft transition-opacity hover:opacity-90"
        >
            {{ __('Onboard institute') }}
        </button>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$institutes"
        :search-placeholder="__('Search institute name or node ID…')"
        :empty-title="__('No institutes found')"
        :empty-description="__('Try another node status or clear search.')"
    >
        <x-slot:filters>
            <div class="inline-flex rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All'), 'active' => __('Active nodes'), 'pending' => __('Pending')] as $key => $label)
                    <button
                        type="button"
                        wire:click="$set('filter', '{{ $key }}')"
                        @class([
                            'rounded-md px-3 py-1.5 font-mono text-[11px] transition-colors',
                            'bg-ink text-paper' => $filter === $key,
                            'text-muted hover:text-ink' => $filter !== $key,
                        ])
                    >{{ $label }}</button>
                @endforeach
            </div>
        </x-slot:filters>

        <x-slot:head>
            <x-ui.data-table-th width="32%">{{ __('Institute & node ID') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Verified students') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Partner employers') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="18%">{{ __('Node status') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="18%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($institutes as $institute)
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-institute-{{ $institute['id'] }}">
                    <x-ui.data-table-td>
                        <div class="min-w-0">
                            <p class="truncate font-medium text-ink">{{ $institute['name'] }}</p>
                            <p class="mt-0.5 font-mono text-[11px] text-muted">{{ $institute['id'] }}</p>
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ number_format($institute['students']) }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $institute['employers'] }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($institute['status'] === 'active')
                            <x-ui.badge tone="ink">{{ __('Active node') }}</x-ui.badge>
                        @else
                            <x-ui.badge tone="subtle">{{ __('Pending accreditation') }}</x-ui.badge>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action
                            type="button"
                            wire:click="openDrawer('{{ $institute['id'] }}')"
                        >{{ __('Manage') }}</x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    <x-portal.modal wire:model="modalOpen" :title="__('Onboard New University / College Node')" maxWidth="max-w-lg">
        <div class="space-y-4">
            <x-form.field>
                <x-form.label>{{ __('Accredited institute name') }}</x-form.label>
                <x-form.input type="text" placeholder="{{ __('Imperial Academy of Computing') }}" />
            </x-form.field>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-form.field>
                    <x-form.label>{{ __('Academic email domain') }}</x-form.label>
                    <x-form.input type="text" placeholder="imperial-computing.edu" />
                </x-form.field>
                <x-form.field>
                    <x-form.label>{{ __('Jurisdiction / city') }}</x-form.label>
                    <x-form.input type="text" placeholder="{{ __('London, UK') }}" />
                </x-form.field>
            </div>
            <x-form.field>
                <x-form.label>{{ __('Career office director & email') }}</x-form.label>
                <x-form.input type="text" placeholder="{{ __('Prof. Marcus Sterling (careers@imperial-computing.edu)') }}" />
            </x-form.field>
        </div>
        <x-slot name="footer">
            <div class="flex items-center justify-end gap-3">
                <button type="button" wire:click="$set('modalOpen', false)" class="rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs hover:border-ink">
                    {{ __('Cancel') }}
                </button>
                <button
                    type="button"
                    class="rounded-xl bg-ink px-5 py-2.5 font-mono text-xs text-paper shadow-soft hover:bg-neutral-800"
                    @click="window.dispatchEvent(new CustomEvent('portal-toast', { detail: { message: '✓ Institute node provisioned under root authority.' } }))"
                >
                    {{ __('Provision institute node') }}
                </button>
            </div>
        </x-slot>
    </x-portal.modal>

    <x-portal.drawer wire:model="drawerOpen" :title="__('Institute Node Governance')">
        @if ($selected)
            <div class="space-y-6">
                @if ($selected['status'] === 'active')
                    <x-ui.badge tone="ink">{{ __('Active node') }}</x-ui.badge>
                @else
                    <x-ui.badge tone="subtle">{{ __('Pending node') }}</x-ui.badge>
                @endif
                <div>
                    <p class="font-mono text-xs uppercase text-muted">{{ $selected['id'] }}</p>
                    <h3 class="mt-1 text-xl font-semibold text-ink">{{ $selected['name'] }}</h3>
                </div>
                <div class="space-y-3 rounded-xl border border-hairline bg-subtle p-5 font-mono text-xs">
                    <div class="flex justify-between">
                        <span class="text-muted">{{ __('Students') }}</span>
                        <span class="text-ink">{{ number_format($selected['students']) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted">{{ __('Employers') }}</span>
                        <span class="text-ink">{{ $selected['employers'] }}</span>
                    </div>
                </div>
            </div>
        @else
            <p class="text-sm text-muted">{{ __('Select an institute node to manage.') }}</p>
        @endif
    </x-portal.drawer>
</div>