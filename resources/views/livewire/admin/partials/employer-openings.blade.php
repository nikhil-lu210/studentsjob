<div class="space-y-3">
    <p class="text-sm text-muted">{{ __('Job posts owned by this company.') }}</p>
    <x-ui.data-table
        :paginator="$openings"
        :search-placeholder="__('Search title or company')"
        :empty-title="__('No openings yet')"
        :empty-description="__('Jobs this employer posts will show up here.')"
    >
        <x-slot:head>
            <x-ui.data-table-th width="40%">{{ __('Opening') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="20%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="20%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="20%">{{ __('Hired') }}</x-ui.data-table-th>
        </x-slot:head>
        <x-slot:body>
            @foreach ($openings as $opening)
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-employer-opening-{{ $opening->id }}">
                    <x-ui.data-table-td>
                        <p class="text-sm font-medium text-ink">{{ $opening->title }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$opening->lifecycle_status?->value === 'published' ? 'ink' : 'subtle'">{{ $opening->lifecycle_status?->label() }}</x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <span class="font-mono text-xs text-ink">{{ (int) $opening->applications_count }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <span class="font-mono text-xs text-ink">{{ (int) $opening->hired_count }}</span>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>
