<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Vacancies') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">
                {{ __('Jobs from partner employers, plus posts your Career Office created. Only the person who created a post, or a Super Admin, can edit it.') }}
            </p>
        </div>
        <a
            href="{{ route('institute.vacancies.create') }}"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper shadow-soft transition-opacity hover:opacity-90"
        >
            {{ __('Post a job') }}
        </a>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$listings"
        :search-placeholder="__('Search title, employer, sector, location…')"
        :empty-title="__('No vacancies in this tab')"
        :empty-description="__('Try another status filter, clear search, or post a job for a partner employer.')"
    >
        <x-slot:filters>
            <div class="inline-flex rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All posts'), 'office' => __('Posted by us')] as $key => $label)
                    <button
                        type="button"
                        wire:click="$set('source', '{{ $key }}')"
                        @class([
                            'rounded-md px-3 py-1.5 font-mono text-[11px] transition-colors',
                            'bg-ink text-paper' => $source === $key,
                            'text-muted hover:text-ink' => $source !== $key,
                        ])
                    >{{ $label }}</button>
                @endforeach
            </div>
            <div class="inline-flex rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['published' => __('Active'), 'paused' => __('Paused'), 'closed' => __('Closed')] as $key => $label)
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

        <x-slot:empty-action>
            <a
                href="{{ route('institute.vacancies.create') }}"
                wire:navigate
                class="inline-flex rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper"
            >
                {{ __('Post a job for an employer') }}
            </a>
        </x-slot:empty-action>

        <x-slot:head>
            <x-ui.data-table-th width="28%">{{ __('Job') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Company') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Deadline') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="12%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($listings as $listing)
                @php
                    $hash = $encoder->encode($listing->id);
                    $manage = ($canManage)($listing);
                    $unpublish = ($canUnpublish)($listing);
                    $unregistered = ($showUnregistered)($listing);
                @endphp
                <tr class="transition-colors hover:bg-subtle" wire:key="vacancy-{{ $listing->id }}">
                    <x-ui.data-table-td>
                        <div class="min-w-0 pr-2">
                            <x-ui.entity-link :href="route('institute.vacancies.show', $hash)" class="block truncate font-medium">{{ $listing->title }}</x-ui.entity-link>
                            <p class="mt-0.5 truncate text-xs text-muted">
                                <x-job.facts :listing="$listing" />
                                <span class="opacity-40">·</span>
                                {{ $listing->location ?: '—' }}
                                <span class="opacity-40">·</span>
                                {{ __(':hired of :places hired', ['hired' => $listing->hiredCount(), 'places' => $listing->positions_to_fill]) }}
                                @if ($listing->sector?->name)
                                    <span class="opacity-40">·</span> {{ $listing->sector->name }}
                                @endif
                            </p>
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($listing->employer)
                            <x-ui.entity-link :href="route('institute.employers.show', $listing->employer)" class="block truncate text-sm">{{ $listing->company_name }}</x-ui.entity-link>
                        @else
                            <p class="truncate text-sm text-ink">{{ $listing->company_name }}</p>
                        @endif
                        @if ($listing->creator?->name)
                            <p class="mt-0.5 truncate text-xs text-muted">{{ $listing->creator->name }}</p>
                        @endif
                        @if ($unregistered)
                            <p class="mt-1 font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Not registered in portal') }}</p>
                        @elseif ($listing->posted_by_institution_id)
                            <p class="mt-1 font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Career Office post') }}</p>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <button
                            type="button"
                            wire:click="openApplicationStats({{ $listing->id }})"
                            class="inline-flex items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            aria-label="{{ __('Application stats for :name', ['name' => $listing->title]) }}"
                        >{{ (int) ($listing->institution_applications_count ?? 0) }}/{{ (int) ($listing->applications_count ?? 0) }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge
                            :tone="$listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published ? 'ink' : 'subtle'"
                        >
                            {{ strtoupper($listing->lifecycle_status->label()) }}
                        </x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $listing->ends_on?->format('d M Y') ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <div class="inline-flex flex-nowrap items-center justify-end gap-1">
                            <x-ui.data-table-action
                                as="a"
                                :href="route('institute.vacancies.show', $hash)"
                                wire:navigate
                            >{{ __('View') }}</x-ui.data-table-action>

                            @if ($manage)
                                <x-ui.data-table-action
                                    as="a"
                                    :href="route('institute.vacancies.edit', $hash)"
                                    wire:navigate
                                >{{ __('Edit') }}</x-ui.data-table-action>
                            @endif

                            @if ($unpublish && $listing->is_published)
                                <x-ui.data-table-action
                                    tone="primary"
                                    wire:click="unpublish('{{ $hash }}')"
                                >{{ __('Unpublish') }}</x-ui.data-table-action>
                            @endif
                        </div>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    @include('livewire.institute.partials.application-stats-modals')
</div>
