<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="min-w-0">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Internship confirmations') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">
            {{ __('Confirm matches before internship hours count toward weekly caps.') }}
        </p>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$pending"
        :search-placeholder="__('Search student, job title, employer…')"
        :empty-title="__('No internship matches awaiting confirmation')"
        :empty-description="__('Clear search or check back when employers accept internship applications.')"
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
            <x-ui.data-table-th width="28%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="34%">{{ __('Placement') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="18%">{{ __('Decided') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="20%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($pending as $application)
                <tr class="transition-colors hover:bg-subtle" wire:key="approval-internship-{{ $application->id }}">
                    <x-ui.data-table-td>
                        <div class="min-w-0 pr-2">
                            @if ($application->studentProfile)
                                <x-ui.entity-link :href="route('institute.students.show', $application->studentProfile)" class="block truncate font-medium">{{ $application->studentProfile->user?->name ?? '—' }}</x-ui.entity-link>
                            @else
                                <p class="truncate font-medium text-ink">—</p>
                            @endif
                            <p class="mt-0.5 truncate text-xs text-muted">{{ $application->studentProfile?->user?->email ?? '—' }}</p>
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <div class="min-w-0 pr-2">
                            @if ($application->jobListing)
                                <x-ui.entity-link :href="route('institute.vacancies.show', $encoder->encode($application->jobListing->id))" class="block truncate text-sm">{{ $application->jobListing->title }}</x-ui.entity-link>
                            @else
                                <p class="truncate text-sm text-ink">—</p>
                            @endif
                            @if ($application->jobListing?->employer)
                                <x-ui.entity-link :href="route('institute.employers.show', $application->jobListing->employer)" class="mt-0.5 block truncate text-xs text-muted">{{ $application->jobListing->company_name }}</x-ui.entity-link>
                            @else
                                <p class="mt-0.5 truncate text-xs text-muted">{{ $application->jobListing?->company_name ?? '—' }}</p>
                            @endif
                            <x-job.facts :listing="$application->jobListing" class="mt-0.5 block truncate text-xs text-muted" />
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $application->decided_at?->format('d M Y') ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action
                            type="button"
                            wire:click="openDrawer({{ $application->id }})"
                        >{{ __('Review') }}</x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Internship match review') }}">
        @if ($selected)
            <div class="space-y-5 p-1">
                <div class="space-y-1">
                    @if ($selected->studentProfile)
                        <x-ui.entity-link :href="route('institute.students.show', $selected->studentProfile)" class="text-lg font-semibold tracking-tight">{{ $selected->studentProfile->user?->name }}</x-ui.entity-link>
                    @endif
                    <p class="text-sm text-muted">
                        @if ($selected->jobListing)
                            <x-ui.entity-link :href="route('institute.vacancies.show', $encoder->encode($selected->jobListing->id))" class="text-sm">{{ $selected->jobListing->title }}</x-ui.entity-link>
                        @endif
                        <span class="opacity-40">·</span>
                        @if ($selected->jobListing?->employer)
                            <x-ui.entity-link :href="route('institute.employers.show', $selected->jobListing->employer)" class="text-sm text-muted">{{ $selected->jobListing->company_name }}</x-ui.entity-link>
                        @else
                            {{ $selected->jobListing?->company_name }}
                        @endif
                        <span class="opacity-40">·</span>
                        <x-job.facts :listing="$selected->jobListing" class="text-sm text-muted" />
                    </p>
                </div>

                <button
                    type="button"
                    wire:click="confirm({{ $selected->id }})"
                    class="w-full rounded-xl bg-ink px-4 py-2.5 font-mono text-xs text-paper"
                >
                    {{ __('Confirm match') }}
                </button>

                <x-form.field>
                    <x-form.label>{{ __('Rejection reason') }}</x-form.label>
                    <x-form.textarea
                        wire:model="rejectReason"
                        rows="4"
                        placeholder="{{ __('Optional note if rejecting this match…') }}"
                    />
                    <x-form.error name="reason" />
                </x-form.field>

                <section class="flex flex-col gap-2">
                    <button
                        type="button"
                        wire:click="reject({{ $selected->id }})"
                        class="w-full rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs"
                    >
                        {{ __('Reject match') }}
                    </button>
                    <button
                        type="button"
                        wire:click="closeDrawer"
                        class="w-full rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs text-muted"
                    >
                        {{ __('Cancel') }}
                    </button>
                </section>
            </div>
        @endif
    </x-portal.drawer>
</div>