<div class="space-y-3">
    <p class="text-sm text-muted">{{ __('Campuses connected to this company. Remove ends an accepted partnership.') }}</p>
    <x-ui.data-table
        :paginator="$collaborations"
        :search-placeholder="__('Search campus or domain')"
        :empty-title="__('No campuses yet')"
        :empty-description="__('Add an institute to start a partnership.')"
    >
        <x-slot:head>
            <x-ui.data-table-th width="34%">{{ __('Institute') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Domain') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="18%">{{ __('Collaboration') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="14%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="14%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>
        <x-slot:body>
            @foreach ($collaborations as $row)
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-employer-campus-{{ $row->id }}">
                    <x-ui.data-table-td>
                        @if ($row->institution)
                            <x-ui.entity-link :href="route('admin.institutes.show', $row->institution)" class="text-sm font-medium">{{ $row->institution->name }}</x-ui.entity-link>
                        @else
                            <p class="text-sm font-medium text-ink">—</p>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="text-sm text-ink">{{ $row->institution?->domain ?: '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$row->status?->value === 'accepted' ? 'ink' : 'subtle'">{{ ucfirst((string) $row->status?->value) }}</x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        @if ($row->institution)
                            <button
                                type="button"
                                wire:click="openCampusApplications({{ $row->institution->id }})"
                                class="inline-flex min-w-8 items-center justify-center whitespace-nowrap rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                                aria-label="{{ __('Applications from this institute and all institutes for :name', ['name' => $row->institution->name]) }}"
                            >{{ (int) $row->campus_applications_count }}/{{ (int) $row->applications_count }}</button>
                        @else
                            <span class="font-mono text-xs text-muted">0</span>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        @if ($row->status?->value === 'accepted')
                            <button type="button" wire:click="openEndCollaboration({{ $row->id }})" class="inline-flex items-center rounded-md border px-2.5 py-1.5 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Remove') }}</button>
                        @endif
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>
