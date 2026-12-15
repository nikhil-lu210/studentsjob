<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Partner employers') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">
                {{ __('Employers with an accepted collaboration. End a partnership here, or report an employer to the Super Admin.') }}
            </p>
        </div>
        <a
            href="{{ route('institute.approvals.employers') }}"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-hairline bg-paper px-4 py-2.5 font-mono text-xs transition-colors hover:border-ink"
        >
            {{ __('Pending approvals') }}
        </a>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$collaborations"
        :search-placeholder="__('Search company, email, phone…')"
        :empty-title="__('No partner employers found')"
        :empty-description="__('Try another filter, clear search, or review pending collaboration requests.')"
    >
        <x-slot:filters>
            <div class="inline-flex rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All'), 'approved' => __('Active'), 'suspended' => __('Suspended')] as $key => $label)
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
                href="{{ route('institute.approvals.employers') }}"
                wire:navigate
                class="inline-flex rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper"
            >
                {{ __('Review pending requests') }}
            </a>
        </x-slot:empty-action>

        <x-slot:head>
            <x-ui.data-table-th width="22%">{{ __('Company') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="20%">{{ __('Contact') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Phone') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="10%">{{ __('Listings') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="12%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($collaborations as $collaboration)
                @php
                    $employer = $collaboration->employer;
                    $status = $employer?->approval_status;
                    $isSuspended = $status === \App\Enums\EmployerApprovalStatus::Suspended;
                @endphp
                <tr class="transition-colors hover:bg-subtle" wire:key="employer-collab-{{ $collaboration->id }}">
                    <x-ui.data-table-td>
                        <div class="min-w-0 pr-2">
                            @if ($employer)
                                <x-ui.entity-link :href="route('institute.employers.show', $employer)" class="block truncate font-medium">{{ $employer->company_name }}</x-ui.entity-link>
                            @else
                                <p class="truncate font-medium text-ink">—</p>
                            @endif
                            @if ($employer?->registration_id)
                                <p class="mt-0.5 truncate font-mono text-[11px] text-muted">{{ $employer->registration_id }}</p>
                            @endif
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <div class="min-w-0">
                            <p class="truncate text-sm text-ink">{{ $employer?->user?->name ?? '—' }}</p>
                            <p class="mt-0.5 truncate text-xs text-muted">{{ $employer?->user?->email ?? '—' }}</p>
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $employer?->phone ?: '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ number_format((int) ($employer?->job_listings_count ?? 0)) }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($employer)
                            <button
                                type="button"
                                wire:click="openApplicationStats({{ $employer->id }})"
                                class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                                aria-label="{{ __('Application stats for :name', ['name' => $employer->company_name]) }}"
                            >{{ (int) ($employer->institution_applications_count ?? 0) }}</button>
                        @else
                            <span class="font-mono text-xs text-muted">0</span>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$isSuspended ? 'subtle' : 'ink'">
                            {{ strtoupper($status?->value ?? '—') }}
                        </x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <div class="inline-flex flex-nowrap items-center justify-end gap-1">
                            @if ($isSuspended)
                                <span class="font-mono text-[11px] text-muted">{{ __('Suspended') }}</span>
                            @else
                                <x-ui.data-table-action
                                    type="button"
                                    wire:click="openDrawer({{ $collaboration->id }})"
                                >{{ __('Manage') }}</x-ui.data-table-action>
                            @endif
                        </div>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    @if ($applicationStats)
        <x-portal.modal wire:model="statsOpen" :title="$applicationStats['name']" maxWidth="max-w-xl">
            <p class="text-sm text-muted">{{ __('Applications from your students to this employer, and who is working there now.') }}</p>

            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($applicationStats['counts'] as $item)
                    <button
                        type="button"
                        wire:click="openApplicationList('{{ $item['key'] }}')"
                        wire:key="employer-stat-{{ $item['key'] }}"
                        class="rounded-xl border border-hairline px-3 py-3 text-left transition-colors hover:border-ink"
                    >
                        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ $item['label'] }}</p>
                        <p class="mt-1 text-lg font-semibold text-ink">{{ $item['value'] }}</p>
                    </button>
                @endforeach
            </div>

            <p class="mt-2 text-xs text-muted">{{ __('Pending means submitted or viewed, and not yet shortlisted.') }}</p>

            <div class="mt-5 space-y-5 border-t border-hairline pt-4">
                <div>
                    <h3 class="text-sm font-semibold text-ink">{{ __('Working now') }}</h3>
                    @if ($applicationStats['current'] === [])
                        <p class="mt-2 text-sm text-muted">{{ __('No students from your institution are working here right now.') }}</p>
                    @else
                        <ul class="mt-3 space-y-3">
                            @foreach ($applicationStats['current'] as $placement)
                                <li class="rounded-xl border border-hairline px-3 py-3" wire:key="employer-current-{{ $loop->index }}">
                                    @include('livewire.institute.partials.employer-placement', ['placement' => $placement, 'whenLabel' => __('Joined')])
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
                                <li class="rounded-xl border border-hairline px-3 py-3" wire:key="employer-upcoming-{{ $loop->index }}">
                                    @include('livewire.institute.partials.employer-placement', ['placement' => $placement, 'whenLabel' => __('Starts')])
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </x-portal.modal>
    @endif

    @if ($applicationList)
        <x-portal.modal wire:model="listOpen" :title="$applicationList['title']" maxWidth="max-w-lg" layer="top">
            @if ($applicationList['rows'] === [])
                <p class="text-sm text-muted">{{ __('No applications in this group.') }}</p>
            @else
                <ul class="divide-y divide-hairline">
                    @foreach ($applicationList['rows'] as $row)
                        <li class="flex items-center gap-3 py-3" wire:key="employer-applicant-{{ $loop->index }}">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-ink font-mono text-xs font-semibold text-paper">{{ $row['initials'] }}</span>
                            <div class="min-w-0 flex-1">
                                @if ($row['profileUrl'])
                                    <a href="{{ $row['profileUrl'] }}" wire:navigate class="block truncate text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $row['name'] }}</a>
                                @else
                                    <p class="truncate text-sm font-medium text-ink">{{ $row['name'] }}</p>
                                @endif
                                <p class="mt-0.5 truncate text-xs text-muted">{{ $row['title'] }}</p>
                            </div>
                            <p class="shrink-0 font-mono text-xs text-muted">{{ $row['appliedAt'] }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-portal.modal>
    @endif

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Manage partner') }}">
        @if ($selected)
            @php($employer = $selected->employer)
            <div class="space-y-5 p-1">
                <div class="space-y-1">
                    <p class="text-lg font-semibold tracking-tight text-ink">{{ $employer?->company_name }}</p>
                    <p class="text-sm text-muted">{{ $employer?->user?->email }}</p>
                    @if ($employer?->phone)
                        <p class="font-mono text-xs text-muted">{{ $employer->phone }}</p>
                    @endif
                </div>

                <div class="rounded-xl border border-hairline bg-subtle px-3.5 py-3 text-xs leading-relaxed text-muted">
                    {{ __('Ending the collaboration removes this employer from your partners. Their account stays active for other institutions. A report goes to the Super Admin, who is the only person who can suspend the account.') }}
                </div>

                <x-form.field>
                    <x-form.label required>{{ __('Note') }}</x-form.label>
                    <x-form.textarea
                        wire:model="note"
                        rows="4"
                        placeholder="{{ __('Why you are ending this partnership, or what the Super Admin should review.') }}"
                    />
                    <x-form.error name="reason" />
                </x-form.field>

                <div class="flex flex-col gap-2">
                    <button
                        type="button"
                        wire:click="endCollaboration({{ $selected->id }})"
                        class="w-full rounded-xl bg-ink px-4 py-2.5 text-sm font-medium text-paper"
                    >
                        {{ __('End collaboration') }}
                    </button>
                    <button
                        type="button"
                        wire:click="report({{ $selected->id }})"
                        class="w-full rounded-xl border border-hairline px-4 py-2.5 text-sm font-medium text-ink"
                    >
                        {{ __('Report to Super Admin') }}
                    </button>
                    <button
                        type="button"
                        wire:click="closeDrawer"
                        class="w-full rounded-xl border border-hairline px-4 py-2.5 text-sm font-medium text-ink"
                    >
                        {{ __('Cancel') }}
                    </button>
                </div>
            </div>
        @endif
    </x-portal.drawer>
</div>
