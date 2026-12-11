<div class="mx-auto max-w-7xl space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Applications & placements') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Read-only tracker of your students’ job applications.') }}</p>
    </div>

    <x-ui.data-table
        :paginator="$applications"
        :search-placeholder="__('Student, job title, or company')"
        :empty-title="__('No applications for your students yet')"
        :empty-description="__('Try another status filter or clear your search.')"
    >
        <x-slot:filters>
            <div class="inline-flex max-w-full flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All')] + collect(\App\Enums\ApplicationStatus::cases())->mapWithKeys(fn ($s) => [$s->value => strtoupper($s->label())])->all() as $key => $label)
                    <button
                        type="button"
                        wire:click="$set('filter', '{{ $key }}')"
                        @class([
                            'rounded-md px-2.5 py-1.5 font-mono text-[10px] transition-colors',
                            'bg-ink text-paper' => $filter === $key,
                            'text-muted hover:text-ink' => $filter !== $key,
                        ])
                    >{{ $label }}</button>
                @endforeach
            </div>
        </x-slot:filters>

        <x-slot:head>
            <x-ui.data-table-th width="24%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="26%">{{ __('Role / job') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Employer') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Applied') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($applications as $application)
                @php
                    $listing = $application->jobListing;
                    $employerName = $listing?->company_name
                        ?: $listing?->employer?->company_name;
                    $statusTone = match ($application->status) {
                        \App\Enums\ApplicationStatus::Accepted,
                        \App\Enums\ApplicationStatus::Offered => 'ink',
                        \App\Enums\ApplicationStatus::Shortlisted,
                        \App\Enums\ApplicationStatus::Viewed => 'default',
                        default => 'subtle',
                    };
                @endphp
                <tr class="transition-colors hover:bg-subtle/80" wire:key="application-{{ $application->id }}">
                    <x-ui.data-table-td>
                        <p class="font-medium text-ink">{{ $application->studentProfile?->user?->name ?? '—' }}</p>
                        <p class="mt-0.5 truncate text-xs text-muted">{{ $application->studentProfile?->user?->email }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <p class="truncate font-medium text-ink">{{ $listing?->title ?? '—' }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="truncate">{{ $employerName ?: '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$statusTone">{{ strtoupper($application->status->label()) }}</x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $application->created_at?->format('d M Y') ?? '—' }}</span>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>