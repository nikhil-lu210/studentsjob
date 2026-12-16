<div class="mx-auto max-w-5xl space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Compliance rules') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Read-only view of active rule sets. Editing remains with Super Admin.') }}</p>
    </div>

    <x-ui.data-table
        :paginator="$ruleSets"
        :search-placeholder="__('Search label or version')"
        :empty-title="__('No compliance rule sets published yet')"
        :empty-description="__('Rule sets will appear here once published by Super Admin.')"
    >
        <x-slot:head>
            <x-ui.data-table-th width="32%">{{ __('Rule set') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Effective') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="10%">{{ __('Rules') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Checks') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($ruleSets as $set)
                <tr class="transition-colors hover:bg-subtle/80" wire:key="compliance-set-{{ $set->id }}">
                    <x-ui.data-table-td>
                        <p class="font-medium text-ink">{{ $set->label }}</p>
                        <p class="mt-0.5 font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Version :v', ['v' => $set->version]) }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">
                            {{ optional($set->effective_from)->format('d M Y') ?? '—' }}
                            @if ($set->effective_to)
                                – {{ $set->effective_to->format('d M Y') }}
                            @endif
                        </span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="font-mono text-xs">{{ $set->rules_count }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$set->is_active ? 'ink' : 'subtle'">
                            {{ $set->is_active ? __('ACTIVE') : __('INACTIVE') }}
                        </x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <ul class="space-y-0.5 text-xs text-muted">
                            @foreach ($set->rules->take(3) as $rule)
                                <li class="truncate">
                                    {{ $rule->check_key?->value ?? $rule->check_key }}
                                    · {{ $rule->student_status?->value ?? __('all') }}
                                </li>
                            @endforeach
                            @if ($set->rules->count() > 3)
                                <li class="font-mono text-[10px]">{{ __('+:more more', ['more' => $set->rules->count() - 3]) }}</li>
                            @endif
                        </ul>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>