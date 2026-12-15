<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Vacancies') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Roles you have posted. Open a job to review who applied, or pause it when you are no longer hiring.') }}</p>
        </div>
        <a
            href="{{ route('employer.jobs.create') }}"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper shadow-soft transition-opacity hover:opacity-90"
        >
            {{ __('Post a job') }}
        </a>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$listings"
        :search-placeholder="__('Search title, location, company…')"
        :empty-title="__('No vacancies in this tab')"
        :empty-description="__('Try another status filter, clear search, or post a job.')"
    >
        <x-slot:filters>
            <div class="inline-flex flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                @foreach ([
                    'all' => __('All'),
                    'draft' => __('Draft'),
                    'published' => __('Active'),
                    'paused' => __('Paused'),
                    'closed' => __('Closed'),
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

        <x-slot:empty-action>
            <a href="{{ route('employer.jobs.create') }}" wire:navigate class="inline-flex rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper">
                {{ __('Post a job') }}
            </a>
        </x-slot:empty-action>

        <x-slot:head>
            <x-ui.data-table-th width="36%">{{ __('Job') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Deadline') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="22%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($listings as $listing)
                @php $hash = $encoder->encode($listing->id); @endphp
                <tr class="transition-colors hover:bg-subtle" wire:key="employer-job-{{ $listing->id }}">
                    <x-ui.data-table-td>
                        <div class="min-w-0 pr-2">
                            <x-ui.entity-link :href="route('employer.jobs.show', $hash)" class="block truncate font-medium">{{ $listing->title }}</x-ui.entity-link>
                            <p class="mt-0.5 truncate text-xs text-muted">
                                <x-job.facts :listing="$listing" />
                                <span class="opacity-40">·</span>
                                {{ $listing->location ?: '—' }}
                                <span class="opacity-40">·</span>
                                {{ __(':hired of :places hired', ['hired' => $listing->hiredCount(), 'places' => $listing->positions_to_fill]) }}
                            </p>
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <button
                            type="button"
                            wire:click="openApplicationStats({{ $listing->id }})"
                            class="inline-flex items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            style="min-width: 2rem"
                            aria-label="{{ __('Application stats for :name', ['name' => $listing->title]) }}"
                        >{{ (int) ($listing->applications_count ?? 0) }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($listing->isFilled())
                            <x-ui.badge tone="ink">{{ __('Filled') }}</x-ui.badge>
                        @else
                            <x-ui.badge :tone="$listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published ? 'ink' : 'subtle'">
                                {{ strtoupper($listing->lifecycle_status->label()) }}
                            </x-ui.badge>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $listing->ends_on?->format('d M Y') ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <div class="inline-flex flex-nowrap items-center justify-end gap-1">
                            <x-ui.data-table-action as="a" :href="route('employer.jobs.show', $hash)" wire:navigate>{{ __('View') }}</x-ui.data-table-action>
                            <x-ui.data-table-action as="a" :href="route('employer.jobs.edit', $hash)" wire:navigate>{{ __('Edit') }}</x-ui.data-table-action>
                            @if ($listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Published && $listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Closed)
                                <x-ui.data-table-action tone="primary" wire:click="publish('{{ $hash }}')">{{ __('Publish') }}</x-ui.data-table-action>
                            @endif
                            @if ($listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published)
                                <x-ui.data-table-action wire:click="pause('{{ $hash }}')">{{ __('Pause') }}</x-ui.data-table-action>
                            @endif
                            @if ($listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Closed)
                                <x-ui.data-table-action tone="danger" wire:click="close('{{ $hash }}')">{{ __('Close') }}</x-ui.data-table-action>
                            @endif
                        </div>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    @if ($applicationStats)
        <x-portal.modal wire:model="statsOpen" :title="$applicationStats['name']" maxWidth="max-w-xl">
            <p class="text-sm text-muted">{{ $applicationStats['intro'] }}</p>
            <div class="mt-4 grid gap-3" style="grid-template-columns: repeat(4, minmax(0, 1fr))">
                @foreach ($applicationStats['counts'] as $item)
                    <button type="button" wire:click="openApplicationList('{{ $item['key'] }}')" class="rounded-xl border border-hairline px-3 py-3 text-left transition-colors hover:border-ink">
                        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ $item['label'] }}</p>
                        <p class="mt-1 text-xl font-semibold text-ink">{{ $item['value'] }}</p>
                    </button>
                @endforeach
            </div>
            <div class="mt-5 space-y-5 border-t border-hairline pt-4">
                <div>
                    <h3 class="text-sm font-semibold text-ink">{{ __('Working now') }}</h3>
                    @if ($applicationStats['current'] === [])
                        <p class="mt-2 text-sm text-muted">{{ __('No one is working in this role right now.') }}</p>
                    @else
                        <ul class="mt-3 space-y-3">
                            @foreach ($applicationStats['current'] as $placement)
                                <li class="rounded-xl border border-hairline px-3 py-3">
                                    @if ($placement['profileUrl'])
                                        <a href="{{ $placement['profileUrl'] }}" wire:navigate class="text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $placement['name'] }}</a>
                                    @else
                                        <p class="text-sm font-medium text-ink">{{ $placement['name'] }}</p>
                                    @endif
                                    <p class="mt-0.5 text-xs text-muted">{{ $placement['detail'] }}@if ($placement['when']) · {{ __('Joined :date', ['date' => $placement['when']]) }}@endif</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                @if ($applicationStats['upcoming'] !== [])
                    <div>
                        <h3 class="text-sm font-semibold text-ink">{{ __('Starting soon') }}</h3>
                        <ul class="mt-3 space-y-3">
                            @foreach ($applicationStats['upcoming'] as $placement)
                                <li class="rounded-xl border border-hairline px-3 py-3">
                                    <p class="text-sm font-medium text-ink">{{ $placement['name'] }}</p>
                                    <p class="mt-0.5 text-xs text-muted">{{ __('Starts :date', ['date' => $placement['when']]) }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </x-portal.modal>
    @endif

    @if ($applicationList)
        <x-portal.modal wire:model="listOpen" :title="$applicationList['title']" maxWidth="max-w-xl" layer="top">
            @if ($applicationList['rows'] === [])
                <p class="text-sm text-muted">{{ __('No applications in this group.') }}</p>
            @else
                <ul class="divide-y divide-hairline">
                    @foreach ($applicationList['rows'] as $row)
                        <li class="flex items-start gap-3 py-3">
                            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-ink font-mono text-xs text-paper">{{ $row['initials'] }}</span>
                            <div class="min-w-0 flex-1">
                                @if ($row['profileUrl'])
                                    <a href="{{ $row['profileUrl'] }}" wire:navigate class="block truncate text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $row['name'] }}</a>
                                @else
                                    <p class="truncate text-sm font-medium text-ink">{{ $row['name'] }}</p>
                                @endif
                                @if ($row['institution'])
                                    <p class="mt-0.5 truncate text-sm text-ink">
                                        @if ($row['institutionUrl'])
                                            <a href="{{ $row['institutionUrl'] }}" wire:navigate class="underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $row['institution'] }}</a>
                                        @else
                                            {{ $row['institution'] }}
                                        @endif
                                    </p>
                                @endif
                                <p class="mt-0.5 text-xs text-muted">
                                    {{ $row['programme'] }}
                                    <span class="opacity-40">·</span>
                                    {{ $row['semester'] }}
                                </p>
                                <p class="mt-0.5 font-mono text-[11px] text-ink">{{ $row['hours'] }}</p>
                            </div>
                            <p class="shrink-0 font-mono text-xs text-muted">{{ $row['appliedAt'] }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-portal.modal>
    @endif
</div>
