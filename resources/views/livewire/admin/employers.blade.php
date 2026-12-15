<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="min-w-0">
        <span class="font-mono text-xs uppercase tracking-wider text-muted">{{ __('Super Admin') }}</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ __('Employer approvals') }}</h1>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$employers"
        :search-placeholder="__('Search company, email, registration ID…')"
        :empty-title="__('No employers in this filter')"
        :empty-description="__('Try another approval status or clear search.')"
    >
        <x-slot:filters>
            <div class="inline-flex flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['pending' => __('Pending'), 'approved' => __('Approved'), 'rejected' => __('Rejected'), 'suspended' => __('Suspended'), 'all' => __('All')] as $key => $label)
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
            <x-ui.data-table-th width="24%">{{ __('Company') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Contact email') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="14%">{{ __('Active vacancies') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="14%">{{ __('Total applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="14%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($employers as $employer)
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-employer-{{ $employer->id }}">
                    <x-ui.data-table-td>
                        <div class="min-w-0">
                            <x-ui.entity-link :href="route('admin.employers.show', $employer)" class="truncate font-medium">{{ $employer->company_name }}</x-ui.entity-link>
                            <p class="mt-0.5 font-mono text-[11px] text-muted">{{ $employer->registration_id }}</p>
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="truncate text-xs">{{ $employer->user?->email }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$employer->isApproved() ? 'subtle' : 'ink'">
                            {{ strtoupper($employer->approval_status->label()) }}
                        </x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <button
                            type="button"
                            wire:click="openActiveVacancies({{ $employer->id }})"
                            class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            aria-label="{{ __('Active vacancies for :name', ['name' => $employer->company_name]) }}"
                        >{{ (int) $employer->active_vacancies_count }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <button
                            type="button"
                            wire:click="openTotalApplications({{ $employer->id }})"
                            class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            aria-label="{{ __('Total applications for :name', ['name' => $employer->company_name]) }}"
                        >{{ (int) $employer->applications_count }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <div class="inline-flex items-center justify-end gap-2">
                            <x-ui.data-table-action as="a" wire:navigate :href="route('admin.employers.show', $employer)">{{ __('View') }}</x-ui.data-table-action>
                            <x-ui.data-table-action
                                type="button"
                                wire:click="openDrawer({{ $employer->id }})"
                            >{{ __('Review') }}</x-ui.data-table-action>
                        </div>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Employer review') }}">
        @if ($selected)
            <div class="space-y-5 p-1">
                <div class="space-y-1">
                    <p class="text-lg font-semibold text-ink">{{ $selected->company_name }}</p>
                    <p class="text-xs text-muted">{{ $selected->registration_id }} · {{ $selected->user?->email }}</p>
                    @if ($selected->phone)
                        <p class="text-xs text-muted">{{ $selected->phone }}</p>
                    @endif
                </div>

                @if (($selected->isRejected() || $selected->isSuspended()) && $selected->rejection_reason)
                    <p class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-950">{{ $selected->rejection_reason }}</p>
                @endif

                @unless ($selected->isApproved())
                    <button
                        type="button"
                        wire:click="approve({{ $selected->id }})"
                        class="w-full rounded-xl bg-ink px-4 py-2.5 font-mono text-xs text-paper"
                    >
                        {{ __('Approve employer') }}
                    </button>
                @endunless

                <x-form.field>
                    <x-form.label>{{ __('Reason') }}</x-form.label>
                    <x-form.textarea wire:model="rejectionReason" rows="3" />
                    <x-form.error name="reason" />
                    @unless ($selected->isRejected())
                        <button
                            type="button"
                            wire:click="reject({{ $selected->id }})"
                            class="mt-2 w-full rounded-xl border px-4 py-2.5 font-mono text-xs text-white hover:opacity-90"
                            style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;"
                        >
                            {{ __('Reject with reason') }}
                        </button>
                    @endunless
                    @if ($selected->isApproved())
                        <button
                            type="button"
                            wire:click="suspend({{ $selected->id }})"
                            class="mt-2 w-full rounded-xl border px-4 py-2.5 font-mono text-xs text-white hover:opacity-90"
                            style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;"
                        >
                            {{ __('Suspend and unpublish listings') }}
                        </button>
                    @endif
                </x-form.field>
            </div>
        @endif
    </x-portal.drawer>

    @if ($vacancyStats)
        <x-portal.modal wire:model="statsOpen" :title="$vacancyStats['name']" maxWidth="max-w-xl">
            <p class="text-sm text-muted">{{ __('Active means published. Each box opens those vacancies.') }}</p>
            <div class="mt-4 grid gap-3" style="grid-template-columns: repeat(4, minmax(0, 1fr))">
                @foreach ($vacancyStats['counts'] as $item)
                    <button
                        type="button"
                        wire:click="openApplicationList('{{ $item['key'] }}')"
                        wire:key="admin-vacancy-stat-{{ $item['key'] }}"
                        class="rounded-xl border border-hairline px-3 py-3 text-left transition-colors hover:border-ink"
                    >
                        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ $item['label'] }}</p>
                        <p class="mt-1 text-lg font-semibold text-ink">{{ $item['value'] }}</p>
                    </button>
                @endforeach
            </div>
            <p class="mt-2 text-xs text-muted">{{ __('Active, paused, closed, and draft together are every vacancy. The table shows the active number.') }}</p>
        </x-portal.modal>
    @endif

    @if ($vacancyList)
        <x-portal.modal wire:model="listOpen" :title="$vacancyList['title']" maxWidth="max-w-lg" layer="top">
            @if ($vacancyList['rows'] === [])
                <p class="text-sm text-muted">{{ __('No vacancies in this group.') }}</p>
            @else
                <ul class="divide-y divide-hairline">
                    @foreach ($vacancyList['rows'] as $row)
                        <li class="flex items-center gap-3 py-3" wire:key="admin-vacancy-row-{{ $loop->index }}">
                            <div class="min-w-0 flex-1">
                                <a href="{{ $row['url'] }}" wire:navigate class="block truncate text-sm font-medium text-ink underline decoration-transparent underline-offset-4 hover:decoration-ink">{{ $row['title'] }}</a>
                                <p class="mt-0.5 truncate text-xs text-muted">{{ __(':positions to fill · :applications applications · :hired hired', ['positions' => $row['positions'], 'applications' => $row['applications'], 'hired' => $row['hired']]) }}</p>
                            </div>
                            <p class="shrink-0 font-mono text-xs text-muted">{{ $row['ends'] }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-portal.modal>
    @endif

    @include('livewire.admin.partials.application-stats-modals')
</div>