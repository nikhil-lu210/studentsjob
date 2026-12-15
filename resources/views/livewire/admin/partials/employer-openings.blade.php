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
                        <x-ui.entity-link :href="route('admin.jobs.show', app(\App\Support\Jobs\JobIdEncoder::class)->encode($opening->id))" class="text-sm font-medium">{{ $opening->title }}</x-ui.entity-link>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$opening->lifecycle_status?->value === 'published' ? 'ink' : 'subtle'">{{ $opening->lifecycle_status?->label() }}</x-ui.badge>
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
