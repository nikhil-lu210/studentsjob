<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('All institutes') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Career offices on the platform, and whether you are already a partner. Open one when you have a partnership or an applicant from that institution.') }}</p>
        </div>
        <a href="{{ route('employer.institutes.collaborate') }}" wire:navigate class="inline-flex shrink-0 rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper">{{ __('Collaborate new') }}</a>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$institutions"
        :search-placeholder="__('Search name, domain, or email')"
        :empty-title="__('No institutes found')"
        :empty-description="__('Clear the search, or ask a career office to join the platform.')"
    >
        <x-slot:head>
            <x-ui.data-table-th width="28%">{{ __('Institute') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Career office') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="18%">{{ __('Partnership') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Your applicants') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="16%"></x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($institutions as $institution)
                @php
                    $partnership = $institution->employerCollaborations->first();
                    $status = $partnership?->status;
                    $canOpen = $status === \App\Enums\EmployerInstitutionStatus::Accepted || (int) $institution->applicant_count > 0;
                @endphp
                <tr class="transition-colors hover:bg-subtle" wire:key="institute-{{ $institution->id }}">
                    <x-ui.data-table-td>
                        @if ($canOpen)
                            <x-ui.entity-link :href="route('employer.institutes.show', $institution)" class="font-medium">{{ $institution->name }}</x-ui.entity-link>
                        @else
                            <p class="font-medium text-ink">{{ $institution->name }}</p>
                        @endif
                        <p class="mt-0.5 truncate text-xs text-muted">{{ $institution->domain ?: '—' }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="truncate">{{ $institution->support_email ?: '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$status === \App\Enums\EmployerInstitutionStatus::Accepted ? 'ink' : 'subtle'">
                            {{ \App\Livewire\Employer\Institutes::partnershipLabel($status) }}
                        </x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <button
                            type="button"
                            wire:click="openApplicationStats({{ $institution->id }})"
                            class="inline-flex items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            style="min-width: 2rem"
                            aria-label="{{ __('Applicant stats for :name', ['name' => $institution->name]) }}"
                        >{{ (int) $institution->applicant_count }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <div class="inline-flex flex-nowrap items-center justify-end gap-1">
                            @if ($canOpen)
                                <x-ui.data-table-action as="a" wire:navigate :href="route('employer.institutes.show', $institution)">{{ __('View') }}</x-ui.data-table-action>
                            @endif
                            @if (! in_array($status, [\App\Enums\EmployerInstitutionStatus::Accepted, \App\Enums\EmployerInstitutionStatus::Pending], true))
                                <x-ui.data-table-action wire:click="request({{ $institution->id }})">{{ __('Send request') }}</x-ui.data-table-action>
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
                        <p class="mt-2 text-sm text-muted">{{ __('No one from this institution is working with you right now.') }}</p>
                    @else
                        <ul class="mt-3 space-y-3">
                            @foreach ($applicationStats['current'] as $placement)
                                <li class="rounded-xl border border-hairline px-3 py-3">
                                    <p class="text-sm font-medium text-ink">{{ $placement['name'] }}</p>
                                    <p class="mt-0.5 text-xs text-muted">{{ $placement['title'] }}@if ($placement['when']) · {{ __('Joined :date', ['date' => $placement['when']]) }}@endif</p>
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
                                    <p class="mt-0.5 text-xs text-muted">{{ $placement['title'] }} · {{ __('Starts :date', ['date' => $placement['when']]) }}</p>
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
                        <li class="flex items-center gap-3 py-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-ink font-mono text-xs text-paper">{{ $row['initials'] }}</span>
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
</div>
