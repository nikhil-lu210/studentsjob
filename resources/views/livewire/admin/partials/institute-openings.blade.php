<div class="space-y-4">
    <x-ui.card>
        <h2 class="text-sm font-semibold text-ink">{{ __('Openings posted by this career office') }}</h2>
        <div class="mt-4 space-y-3">
            @php $barTotal = max(1, collect($openingBars)->sum('value')); @endphp
            @foreach ($openingBars as $item)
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
        :paginator="$openings"
        :search-placeholder="__('Search title or company')"
        :empty-title="__('No openings yet')"
        :empty-description="__('Jobs created by this career office will show up here.')"
    >
        <x-slot:head>
            <x-ui.data-table-th width="24%">{{ __('Opening') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Company') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Created') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Deadline') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="10%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="8%">{{ __('Hired') }}</x-ui.data-table-th>
        </x-slot:head>
        <x-slot:body>
            @foreach ($openings as $opening)
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-campus-opening-{{ $opening->id }}">
                    <x-ui.data-table-td>
                        <x-ui.entity-link :href="route('admin.jobs.show', app(\App\Support\Jobs\JobIdEncoder::class)->encode($opening->id))" class="text-sm font-medium">{{ $opening->title }}</x-ui.entity-link>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($opening->employer)
                            <x-ui.entity-link :href="route('admin.employers.show', $opening->employer)" class="text-sm">{{ $opening->company_name ?: $opening->employer->company_name }}</x-ui.entity-link>
                        @else
                            <span class="text-sm text-ink">{{ $opening->company_name ?: '—' }}</span>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$opening->lifecycle_status?->value === 'published' ? 'ink' : 'subtle'">{{ $opening->lifecycle_status?->label() }}</x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $opening->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $opening->ends_on?->format('d M Y') ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <button
                            type="button"
                            wire:click="openListingApplications({{ $opening->id }})"
                            class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            aria-label="{{ __('Application stats for :name', ['name' => $opening->title]) }}"
                        >{{ (int) $opening->applications_count }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <button
                            type="button"
                            wire:click="openListingApplications({{ $opening->id }}, true)"
                            class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            aria-label="{{ __('Hired applicants for :name', ['name' => $opening->title]) }}"
                        >{{ (int) $opening->hired_count }}</button>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>
