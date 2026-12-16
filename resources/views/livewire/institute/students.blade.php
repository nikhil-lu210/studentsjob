<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Students') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">
                {{ __('Search students registered under your institution and check document review status.') }}
            </p>
        </div>
        <a
            href="{{ route('institute.approvals.students') }}"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-hairline bg-paper px-4 py-2.5 font-mono text-xs transition-colors hover:border-ink"
        >
            {{ __('Pending document reviews') }}
        </a>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$profiles"
        :search-placeholder="__('Name, email, or student ID')"
        :empty-title="__('No students found')"
        :empty-description="__('Adjust your search or filter, or confirm your institution is active so students can register with your email domain.')"
    >
        <x-slot:filters>
            <div class="inline-flex rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All'), 'pending' => __('Pending'), 'approved' => __('Approved'), 'rejected' => __('Rejected')] as $key => $label)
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
                href="{{ route('institute.overview') }}"
                wire:navigate
                class="inline-flex rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] hover:border-ink"
            >
                {{ __('Back to overview →') }}
            </a>
        </x-slot:empty-action>

        <x-slot:head>
            <x-ui.data-table-th width="22%">{{ __('Name') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Email') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Student ID') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Documents') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="18%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($profiles as $profile)
                @php
                    $docs = $profile->documents_status;
                    $pending = $docs === \App\Enums\DocumentsStatus::Pending;
                @endphp
                <tr class="transition-colors hover:bg-subtle" wire:key="student-{{ $profile->id }}">
                    <x-ui.data-table-td>
                        <x-ui.entity-link :href="route('institute.students.show', $profile)" class="block truncate font-medium">{{ $profile->user?->name }}</x-ui.entity-link>
                        @if ($profile->user?->hasRole('alumni'))
                            <p class="mt-0.5 font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Alumni') }}</p>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="truncate">{{ $profile->user?->email }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="font-mono text-xs">{{ $profile->student_id ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$docs === \App\Enums\DocumentsStatus::Approved ? 'ink' : 'subtle'">
                            {{ strtoupper($docs?->value ?? '—') }}
                        </x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <button
                            type="button"
                            wire:click="openApplicationStats({{ $profile->id }})"
                            class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            aria-label="{{ __('Application stats for :name', ['name' => $profile->user?->name]) }}"
                        >{{ $profile->job_applications_count }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action
                            as="a"
                            :href="route('institute.students.show', $profile)"
                            wire:navigate
                        >{{ $pending ? __('Review') : __('View') }}</x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    @if ($applicationStats)
        <x-portal.modal wire:model="statsOpen" :title="$applicationStats['name']" maxWidth="max-w-xl">
            <p class="text-sm text-muted">{{ __('Applications submitted through the platform, and where this student is placed now.') }}</p>

            <div class="mt-4 grid gap-3" style="grid-template-columns: repeat(4, minmax(0, 1fr))">
                @foreach ($applicationStats['counts'] as $item)
                    <button
                        type="button"
                        wire:click="openApplicationList('{{ $item['key'] }}')"
                        wire:key="stat-{{ $item['key'] }}"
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
                        <p class="mt-2 text-sm text-muted">{{ __('Not in a placement right now.') }}</p>
                    @else
                        <ul class="mt-3 space-y-3">
                            @foreach ($applicationStats['current'] as $placement)
                                <li class="rounded-xl border border-hairline px-3 py-3" wire:key="current-{{ $loop->index }}">
                                    @include('livewire.institute.partials.student-placement', ['placement' => $placement])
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
                                <li class="rounded-xl border border-hairline px-3 py-3" wire:key="upcoming-{{ $loop->index }}">
                                    @include('livewire.institute.partials.student-placement', ['placement' => $placement])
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
                <p class="text-sm text-muted">{{ __('No job posts in this group.') }}</p>
            @else
                <ul class="divide-y divide-hairline">
                    @foreach ($applicationList['rows'] as $row)
                        <li class="flex items-center gap-3 py-3" wire:key="student-job-{{ $loop->index }}">
                            <div class="min-w-0 flex-1">
                                @if ($row['jobUrl'])
                                    <a href="{{ $row['jobUrl'] }}" wire:navigate class="block truncate text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $row['title'] }}</a>
                                @else
                                    <p class="truncate text-sm font-medium text-ink">{{ $row['title'] }}</p>
                                @endif
                                <p class="mt-0.5 truncate text-xs text-muted">{{ $row['company'] }}</p>
                            </div>
                            <p class="shrink-0 font-mono text-xs text-muted">{{ $row['appliedAt'] }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-portal.modal>
    @endif
</div>
