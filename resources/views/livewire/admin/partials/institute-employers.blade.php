<div class="space-y-4">
    <x-ui.card>
        <h2 class="text-sm font-semibold text-ink">{{ __('Collaborations') }}</h2>
        <div class="mt-4 space-y-3">
            @php $barTotal = max(1, collect($employerBars)->sum('value')); @endphp
            @foreach ($employerBars as $item)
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

    <x-ui.data-table
        :paginator="$employerRows"
        :search-placeholder="__('Search company or email')"
        :empty-title="__('No employers yet')"
        :empty-description="__('Collaboration requests and partnerships will show up here.')"
    >
        <x-slot:head>
            <x-ui.data-table-th width="28%">{{ __('Employer') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Contact') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Company') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Collaboration') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="12%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="12%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>
        <x-slot:body>
            @foreach ($employerRows as $row)
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-campus-employer-{{ $row->id }}">
                    <x-ui.data-table-td>
                        @if ($row->employer)
                            <x-ui.entity-link :href="route('admin.employers.show', $row->employer)" class="text-sm font-medium">{{ $row->employer->company_name }}</x-ui.entity-link>
                        @else
                            <p class="text-sm font-medium text-ink">—</p>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="text-sm text-ink">{{ $row->employer?->user?->email ?: '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="text-sm text-ink">{{ $row->employer?->approval_status?->value ? ucfirst($row->employer->approval_status->value) : '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$row->status?->value === 'accepted' ? 'ink' : 'subtle'">{{ ucfirst((string) $row->status?->value) }}</x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        @if ($row->employer)
                            <button
                                type="button"
                                wire:click="openEmployerApplications({{ $row->employer->id }})"
                                class="inline-flex min-w-8 items-center justify-center whitespace-nowrap rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                                aria-label="{{ __('Applications from this institute and all institutes for :name', ['name' => $row->employer->company_name]) }}"
                            >{{ (int) $row->employer->campus_applications_count }}/{{ (int) $row->employer->applications_count }}</button>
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
