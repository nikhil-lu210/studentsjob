<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="min-w-0">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Reported listings') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">
            {{ __('Review student-reported jobs from collaborating employers. You can unpublish only listings your Career Office created.') }}
        </p>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$listings"
        :search-placeholder="__('Search title, employer, report reason…')"
        :empty-title="__('No reported listings from partner employers')"
        :empty-description="__('Clear search or monitor vacancies from collaborating employers.')"
    >
        <x-slot:empty-action>
            <a
                href="{{ route('institute.vacancies') }}"
                wire:navigate
                class="inline-flex rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper"
            >
                {{ __('Browse vacancies') }}
            </a>
        </x-slot:empty-action>

        <x-slot:head>
            <x-ui.data-table-th width="30%">{{ __('Job title') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Employer') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="28%">{{ __('Reason / status') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="20%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($listings as $listing)
                @php
                    $hash = $encoder->encode($listing->id);
                    $manage = ($canManage)($listing);
                    $reportCount = $listing->reports->count();
                    $latestReason = $listing->reports->sortByDesc('created_at')->first()?->reason;
                @endphp
                <tr class="transition-colors hover:bg-subtle" wire:key="reported-listing-{{ $listing->id }}">
                    <x-ui.data-table-td>
                        <x-ui.entity-link :href="route('institute.vacancies.show', $hash)" class="block truncate font-medium">{{ $listing->title }}</x-ui.entity-link>
                        <x-job.facts :listing="$listing" class="mt-0.5 block truncate text-xs text-muted" />
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($listing->employer)
                            <x-ui.entity-link :href="route('institute.employers.show', $listing->employer)" class="block truncate text-sm">{{ $listing->company_name }}</x-ui.entity-link>
                        @else
                            <p class="truncate text-sm text-ink">{{ $listing->company_name }}</p>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <div class="min-w-0 space-y-1.5">
                            <x-ui.badge tone="ink">
                                {{ __('REPORTED') }} ×{{ $reportCount }}
                            </x-ui.badge>
                            @if ($latestReason)
                                <p class="line-clamp-2 text-xs text-muted">{{ $latestReason }}</p>
                            @endif
                            <x-ui.badge :tone="$listing->is_published ? 'ink' : 'subtle'">
                                {{ strtoupper($listing->lifecycle_status->label()) }}
                            </x-ui.badge>
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <div class="inline-flex flex-nowrap items-center justify-end gap-1">
                            @if ($manage && $listing->is_published)
                                <x-ui.data-table-action
                                    tone="primary"
                                    wire:click="unpublish('{{ $hash }}')"
                                    wire:confirm="{{ __('Unpublish this listing?') }}"
                                >{{ __('Unpublish') }}</x-ui.data-table-action>
                            @elseif (! $manage)
                                <span class="font-mono text-[11px] text-muted">{{ __('Employer-owned') }}</span>
                            @else
                                <span class="font-mono text-[11px] text-muted">{{ __('Unpublished') }}</span>
                            @endif
                        </div>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>