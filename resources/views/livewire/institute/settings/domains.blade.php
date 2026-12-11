<div class="mx-auto max-w-3xl space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Allowed email domains') }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('Students and staff must use these domains when registering.') }}</p>
    </div>

    <x-ui.card class="space-y-4">
        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Add domain') }}</p>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <x-form.field class="min-w-0 flex-1">
                <x-form.label required>{{ __('Domain') }}</x-form.label>
                <x-form.input wire:model="newDomain" placeholder="university.ac.cy" />
                <x-form.error name="newDomain" />
            </x-form.field>
            <button
                type="button"
                wire:click="addDomain"
                class="inline-flex shrink-0 rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper shadow-soft transition-opacity hover:opacity-90"
            >
                {{ __('Add') }}
            </button>
        </div>
    </x-ui.card>

    <x-ui.data-table
        :paginator="$domains"
        :search-placeholder="__('Search domains')"
        :empty-title="__('No email domains yet')"
        :empty-description="__('Add an allowed domain so students can register with institutional email.')"
        :show-per-page="false"
    >
        <x-slot:head>
            <x-ui.data-table-th width="46%">{{ __('Domain') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="32%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($domains as $domain)
                <tr class="transition-colors hover:bg-subtle/80" wire:key="domain-{{ $domain->id }}">
                    <x-ui.data-table-td>
                        <span class="font-mono text-sm">{{ $domain->domain }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$domain->is_active ? 'ink' : 'subtle'">
                            {{ $domain->is_active ? __('ACTIVE') : __('INACTIVE') }}
                        </x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <div class="inline-flex flex-nowrap items-center justify-end gap-1">
                            <x-ui.data-table-action wire:click="toggle({{ $domain->id }})">
                                {{ $domain->is_active ? __('Deactivate') : __('Activate') }}
                            </x-ui.data-table-action>
                            <x-ui.data-table-action
                                wire:click="delete({{ $domain->id }})"
                                wire:confirm="{{ __('Remove this domain?') }}"
                            >{{ __('Delete') }}</x-ui.data-table-action>
                        </div>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>