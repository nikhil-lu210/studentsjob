<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <span class="font-mono text-xs uppercase tracking-wider text-muted">{{ __('Your listings') }}</span>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ __('Jobs') }}</h1>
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
        :empty-title="__('Nothing here yet')"
        :empty-description="__('Try another status filter, clear search, or post a job to create your first draft.')"
    >
        <x-slot:filters>
            <div class="inline-flex rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All'), 'draft' => __('Draft'), 'published' => __('Live'), 'paused' => __('Paused'), 'closed' => __('Closed')] as $key => $label)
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
                href="{{ route('employer.jobs.create') }}"
                wire:navigate
                class="inline-flex rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper"
            >
                {{ __('Post a job') }}
            </a>
        </x-slot:empty-action>

        <x-slot:head>
            <x-ui.data-table-th width="34%">{{ __('Job') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Hours / deadline') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="30%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($listings as $listing)
                @php $hash = $encoder->encode($listing->id); @endphp
                <tr class="transition-colors hover:bg-subtle" wire:key="employer-job-{{ $listing->id }}">
                    <x-ui.data-table-td>
                        <div class="min-w-0 pr-2">
                            <x-ui.entity-link :href="route('employer.jobs.applicants', $hash)" class="block truncate font-medium">{{ $listing->title }}</x-ui.entity-link>
                            <p class="mt-0.5 truncate text-xs text-muted">
                                {{ $listing->location ?: '—' }}
                                <span class="opacity-40">·</span> {{ $listing->employment_type->label() }}
                            </p>
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge
                            :tone="$listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published ? 'ink' : 'subtle'"
                        >
                            {{ strtoupper($listing->lifecycle_status->label()) }}
                        </x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">
                            @if ($listing->scheduled_hours_per_week)
                                {{ __(':hours hrs/wk', ['hours' => $listing->scheduled_hours_per_week]) }}
                                <span class="opacity-40">·</span>
                            @endif
                            {{ __(':hired of :places hired', ['hired' => $listing->hiredCount(), 'places' => $listing->positions_to_fill]) }}
                            <span class="opacity-40">·</span>
                            {{ $listing->ends_on?->format('d M Y') ?? '—' }}
                        </span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <div class="inline-flex flex-nowrap items-center justify-end gap-1">
                            <x-ui.data-table-action
                                as="a"
                                :href="route('employer.jobs.applicants', $hash)"
                                wire:navigate
                            >{{ __('Applicants') }}</x-ui.data-table-action>
                            <x-ui.data-table-action
                                as="a"
                                :href="route('employer.jobs.edit', $hash)"
                                wire:navigate
                            >{{ __('Edit') }}</x-ui.data-table-action>
                            @if ($listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Published && $listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Closed)
                                <x-ui.data-table-action
                                    tone="primary"
                                    wire:click="publish('{{ $hash }}')"
                                >{{ __('Publish') }}</x-ui.data-table-action>
                            @endif
                            @if ($listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published)
                                <x-ui.data-table-action
                                    wire:click="pause('{{ $hash }}')"
                                >{{ __('Pause') }}</x-ui.data-table-action>
                            @endif
                            @if ($listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Closed)
                                <x-ui.data-table-action
                                    wire:click="close('{{ $hash }}')"
                                    wire:confirm="{{ __('Close this listing permanently?') }}"
                                >{{ __('Close') }}</x-ui.data-table-action>
                            @endif
                        </div>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>