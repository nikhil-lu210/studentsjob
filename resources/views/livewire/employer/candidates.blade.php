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
            <x-ui.data-table-th width="28%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Programme') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Institution') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Latest status') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="12%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($students as $student)
                @php $application = $student->jobApplications->first(); @endphp
                <tr class="cursor-pointer transition-colors hover:bg-subtle" wire:key="candidate-{{ $student->id }}" wire:click="openDrawer({{ $student->id }})">
                    <x-ui.data-table-td>
                        <p class="font-medium text-ink">{{ $student->user?->name ?? '—' }}</p>
                        <p class="mt-0.5 truncate font-mono text-[11px] text-muted">{{ $student->student_id }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>{{ $student->program?->name ?? '—' }}</x-ui.data-table-td>
                    <x-ui.data-table-td>{{ $student->institution?->name ?? '—' }}</x-ui.data-table-td>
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
                    <dd class="text-right text-ink">{{ $selected->program?->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-muted">{{ __('Institution') }}</dt>
                    <dd class="text-right text-ink">{{ $selected->institution?->name ?? '—' }}</dd>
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
</div>
