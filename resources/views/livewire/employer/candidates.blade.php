<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="min-w-0">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Candidates') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Students appear here only after they apply to one of your job posts.') }}</p>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$students"
        :search-placeholder="__('Search name, email, student ID, or programme')"
        :empty-title="__('No applicants yet')"
        :empty-description="__('When a student applies to one of your jobs, their details show up here.')"
    >
        <x-slot:filters>
            <div class="inline-flex flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                @foreach ([
                    'all' => __('All (:count)', ['count' => $counts['all']]),
                    'submitted' => __('Submitted (:count)', ['count' => $counts['submitted']]),
                    'shortlisted' => __('Shortlisted (:count)', ['count' => $counts['shortlisted']]),
                    'offered' => __('Offered (:count)', ['count' => $counts['offered']]),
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
            <x-ui.data-table-th width="32%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Eligible hours') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Hired') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Latest status') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="12%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($students as $student)
                @php $application = $student->jobApplications->first(); @endphp
                <tr class="cursor-pointer transition-colors hover:bg-subtle" wire:key="candidate-{{ $student->id }}" wire:click="openDrawer({{ $student->id }})">
                    <x-ui.data-table-td>
                        <p class="font-medium text-ink">{{ $student->user?->name ?? '—' }}</p>
                        @if ($student->institution)
                            <p class="mt-0.5" onclick="event.stopPropagation()">
                                <x-ui.entity-link :href="route('employer.institutes.show', $student->institution)">{{ $student->institution->name }}</x-ui.entity-link>
                            </p>
                        @endif
                        <p class="mt-0.5 text-xs text-muted">
                            {{ $student->program?->name ?? __('Programme not set') }}
                            <span class="opacity-40">·</span>
                            {{ $student->semester_label }}
                        </p>
                        <p class="mt-0.5 truncate font-mono text-[11px] text-muted">{{ $student->student_id }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="font-mono text-xs text-ink">{{ $student->hours_label }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($student->currently_hired)
                            <x-ui.badge tone="ink">{{ __('Hired') }}</x-ui.badge>
                        @elseif ($student->starting_soon)
                            <x-ui.badge tone="subtle">{{ __('Starting soon') }}</x-ui.badge>
                        @else
                            <x-ui.badge tone="subtle">{{ __('Not hired') }}</x-ui.badge>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <button
                            type="button"
                            wire:click.stop="openApplicationStats({{ $student->id }})"
                            class="inline-flex items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            style="min-width: 2rem"
                            aria-label="{{ __('Application stats for :name', ['name' => $student->user?->name]) }}"
                        >{{ $student->company_applications_count }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge tone="subtle">{{ strtoupper($application?->status?->label() ?? '—') }}</x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action type="button" wire:click.stop="openDrawer({{ $student->id }})">{{ __('View') }}</x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    <x-portal.drawer wire:model="drawerOpen" width="max-w-lg">
        @if ($selected)
            @php $application = $selected->jobApplications->first(); @endphp
            <x-slot:header>
                <div class="space-y-1">
                    <x-ui.badge tone="subtle">{{ strtoupper($application?->status?->label() ?? '—') }}</x-ui.badge>
                    <h2 class="text-lg font-semibold text-ink">{{ $selected->user?->name }}</h2>
                    <p class="font-mono text-xs text-muted">{{ $selected->user?->email }}</p>
                </div>
            </x-slot:header>

            <dl class="space-y-3 text-sm">
                <div class="flex justify-between gap-3">
                    <dt class="text-muted">{{ __('Student ID') }}</dt>
                    <dd class="text-ink">{{ $selected->student_id ?: '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-muted">{{ __('Programme') }}</dt>
                    <dd class="text-right text-ink">
                        {{ $selected->program?->name ?? '—' }}
                        <span class="mt-0.5 block text-xs text-muted">{{ $selected->semester_label }}</span>
                    </dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-muted">{{ __('Institution') }}</dt>
                    <dd class="text-right text-ink">
                        @if ($selected->institution)
                            <x-ui.entity-link :href="route('employer.institutes.show', $selected->institution)">{{ $selected->institution->name }}</x-ui.entity-link>
                        @else
                            —
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-muted">{{ __('Eligible hours') }}</dt>
                    <dd class="text-ink">{{ $selected->hours_label }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-muted">{{ __('Hired') }}</dt>
                    <dd class="text-ink">
                        @if ($selected->currently_hired)
                            {{ __('Hired') }}
                        @elseif ($selected->starting_soon)
                            {{ __('Starting soon') }}
                        @else
                            {{ __('Not hired') }}
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-muted">{{ __('Phone') }}</dt>
                    <dd class="text-ink">{{ $selected->phone ?: '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-muted">{{ __('Applied for') }}</dt>
                    <dd class="text-right text-ink">
                        @if ($application?->jobListing)
                            <x-ui.entity-link :href="route('employer.jobs.applicants', app(\App\Support\Jobs\JobIdEncoder::class)->encode($application->jobListing->id))">{{ $application->jobListing->title }}</x-ui.entity-link>
                            <span class="mt-0.5 block text-xs text-muted"><x-job.facts :listing="$application->jobListing" /></span>
                        @else
                            —
                        @endif
                    </dd>
                </div>
            </dl>
        @else
            <p class="text-sm text-muted">{{ __('Select a student who has applied to one of your jobs.') }}</p>
        @endif
    </x-portal.drawer>

    @if ($applicationStats)
        <x-portal.modal wire:model="statsOpen" :title="$statsStudentName" maxWidth="max-w-xl">
            <p class="text-sm text-muted">{{ $applicationStats['intro'] }}</p>
            <div class="mt-4 grid gap-3" style="grid-template-columns: repeat(4, minmax(0, 1fr))">
                @foreach ($applicationStats['counts'] as $item)
                    <button
                        type="button"
                        wire:click="openApplicationList('{{ $item['key'] }}')"
                        class="rounded-xl border border-hairline px-3 py-3 text-left transition-colors hover:border-ink"
                    >
                        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ $item['label'] }}</p>
                        <p class="mt-1 text-xl font-semibold text-ink">{{ $item['value'] }}</p>
                    </button>
                @endforeach
            </div>

            <div class="mt-5 space-y-5">
                <div>
                    <h3 class="text-sm font-semibold text-ink">{{ __('Working now') }}</h3>
                    @if ($applicationStats['working'] === [])
                        <p class="mt-2 text-sm text-muted">{{ __('Not working at your company right now.') }}</p>
                    @else
                        <ul class="mt-3 space-y-3">
                            @foreach ($applicationStats['working'] as $placement)
                                <li class="rounded-xl border border-hairline px-3 py-3" wire:key="working-{{ $loop->index }}">
                                    @if ($placement['url'])
                                        <a href="{{ $placement['url'] }}" wire:navigate class="text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $placement['title'] }}</a>
                                    @else
                                        <p class="text-sm font-medium text-ink">{{ $placement['title'] }}</p>
                                    @endif
                                    <p class="mt-0.5 text-xs text-muted">
                                        {{ $placement['hours'] ? __(':hours hrs/wk', ['hours' => $placement['hours']]) : '' }}
                                        @if ($placement['when'])
                                            <span class="opacity-40">·</span> {{ __('Joined :date', ['date' => $placement['when']]) }}
                                        @endif
                                    </p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                @if ($applicationStats['starting'] !== [])
                    <div>
                        <h3 class="text-sm font-semibold text-ink">{{ __('Starting soon') }}</h3>
                        <ul class="mt-3 space-y-3">
                            @foreach ($applicationStats['starting'] as $placement)
                                <li class="rounded-xl border border-hairline px-3 py-3" wire:key="starting-{{ $loop->index }}">
                                    <p class="text-sm font-medium text-ink">{{ $placement['title'] }}</p>
                                    <p class="mt-0.5 text-xs text-muted">{{ __('Starts :date', ['date' => $placement['when']]) }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </x-portal.modal>
    @endif

    @if ($listOpen)
        <x-portal.modal wire:model="listOpen" :title="$this->listTitle()" maxWidth="max-w-lg" layer="top">
            @if ($applicationList === [])
                <p class="text-sm text-muted">{{ __('No job posts in this group.') }}</p>
            @else
                <ul class="divide-y divide-hairline">
                    @foreach ($applicationList as $row)
                        <li class="flex items-center gap-3 py-3" wire:key="company-job-{{ $loop->index }}">
                            <div class="min-w-0 flex-1">
                                @if ($row['url'])
                                    <a href="{{ $row['url'] }}" wire:navigate class="block truncate text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $row['title'] }}</a>
                                @else
                                    <p class="truncate text-sm font-medium text-ink">{{ $row['title'] }}</p>
                                @endif
                            </div>
                            <p class="shrink-0 font-mono text-xs text-muted">{{ $row['applied_at'] }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-portal.modal>
    @endif
</div>
