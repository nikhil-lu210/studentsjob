<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="min-w-0">
        <span class="font-mono text-xs uppercase tracking-wider text-muted">{{ __('Listing oversight') }}</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ __('Jobs') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Every vacancy on the platform. Open a count to see who applied, or open the job for the full post.') }}</p>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$listings"
        :search-placeholder="__('Search title, employer, sector, location…')"
        :empty-title="__('No listings in this filter')"
        :empty-description="__('Try another status filter or clear search.')"
    >
        <x-slot:filters>
            <div class="inline-flex flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                @foreach ([
                    'published' => __('Active'),
                    'paused' => __('Paused'),
                    'closed' => __('Closed'),
                    'draft' => __('Draft'),
                    'reported' => __('Reported'),
                    'all' => __('All'),
                ] as $key => $label)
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
            <x-ui.data-table-th width="24%">{{ __('Job') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Employer') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Created') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="10%">{{ __('Deadline') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="8%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="8%">{{ __('Hired') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="10%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="12%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($listings as $listing)
                @php $hash = $encoder->encode($listing->id); @endphp
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-job-{{ $listing->id }}">
                    <x-ui.data-table-td>
                        <div class="min-w-0 pr-2">
                            <x-ui.entity-link :href="route('admin.jobs.show', $hash)" class="truncate font-medium">{{ $listing->title }}</x-ui.entity-link>
                            <p class="mt-0.5 truncate text-xs text-muted">
                                <x-job.facts :listing="$listing" />
                                <span class="opacity-40">·</span>
                                {{ $listing->location ?: '—' }}
                                <span class="opacity-40">·</span>
                                {{ __(':hired of :places hired', ['hired' => (int) $listing->hired_count, 'places' => $listing->positions_to_fill]) }}
                                @if ($listing->sector?->name)
                                    <span class="opacity-40">·</span> {{ $listing->sector->name }}
                                @endif
                            </p>
                            @if ($listing->reports->count())
                                <p class="mt-1">
                                    <x-ui.badge tone="ink">{{ __('Reported') }} ×{{ $listing->reports->count() }}</x-ui.badge>
                                </p>
                            @endif
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($listing->employer)
                            <x-ui.entity-link :href="route('admin.employers.show', $listing->employer)" class="truncate text-sm">{{ $listing->company_name }}</x-ui.entity-link>
                        @else
                            <p class="truncate text-sm text-ink">{{ $listing->company_name }}</p>
                        @endif
                        @if ($listing->postedByInstitution)
                            <p class="mt-0.5 truncate text-xs text-muted">
                                <x-ui.entity-link :href="route('admin.institutes.show', $listing->postedByInstitution)" class="text-xs">{{ $listing->postedByInstitution->name }}</x-ui.entity-link>
                            </p>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $listing->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $listing->ends_on?->format('d M Y') ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <button
                            type="button"
                            wire:click="openListingApplications({{ $listing->id }})"
                            class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            aria-label="{{ __('Application stats for :name', ['name' => $listing->title]) }}"
                        >{{ (int) $listing->applications_count }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <button
                            type="button"
                            wire:click="openListingApplications({{ $listing->id }}, true)"
                            class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            aria-label="{{ __('Hired applicants for :name', ['name' => $listing->title]) }}"
                        >{{ (int) $listing->hired_count }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge
                            :tone="$listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published ? 'ink' : 'subtle'"
                        >
                            {{ strtoupper($listing->lifecycle_status->label()) }}
                        </x-ui.badge>
                        @if ($listing->isFilled())
                            <p class="mt-1"><x-ui.badge tone="subtle">{{ __('Filled') }}</x-ui.badge></p>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <div class="inline-flex flex-nowrap items-center justify-end gap-1">
                            <x-ui.data-table-action as="a" wire:navigate :href="route('admin.jobs.show', $hash)">{{ __('View') }}</x-ui.data-table-action>
                            @if ($listing->is_published)
                                <x-ui.data-table-action tone="danger" wire:click="unpublish('{{ $hash }}')">{{ __('Unpublish') }}</x-ui.data-table-action>
                            @endif
                        </div>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    @include('livewire.admin.partials.application-stats-modals')
</div>