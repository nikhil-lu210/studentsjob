<div class="mx-auto max-w-7xl space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Applications & placements') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Applications from your students. Open a row to see the student and, for jobs your office posted, to shortlist, reject, or offer.') }}</p>
    </div>

    <x-ui.data-table
        :paginator="$applications"
        :search-placeholder="__('Student, job title, or company')"
        :empty-title="__('No applications for your students yet')"
        :empty-description="__('Try another status filter or clear your search.')"
    >
        <x-slot:filters>
            <div class="inline-flex rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All jobs'), 'office' => __('Posted by us')] as $key => $label)
                    <button
                        type="button"
                        wire:click="$set('source', '{{ $key }}')"
                        @class([
                            'rounded-md px-2.5 py-1.5 font-mono text-[10px] transition-colors',
                            'bg-ink text-paper' => $source === $key,
                            'text-muted hover:text-ink' => $source !== $key,
                        ])
                    >{{ $label }}</button>
                @endforeach
            </div>
            <div class="inline-flex max-w-full flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All'), 'pending' => __('Pending')] + collect(\App\Enums\ApplicationStatus::cases())->mapWithKeys(fn ($s) => [$s->value => strtoupper($s->label())])->all() as $key => $label)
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
            <x-ui.data-table-th width="22%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Role / job') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="18%">{{ __('Employer') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Applied') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="10%"></x-ui.data-table-th>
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
                        @if ($application->studentProfile)
                            <a href="{{ route('institute.students.show', $application->studentProfile) }}" wire:navigate class="font-medium text-ink underline decoration-transparent underline-offset-4 hover:decoration-ink">{{ $application->studentProfile->user?->name ?? '—' }}</a>
                        @else
                            <p class="font-medium text-ink">—</p>
                        @endif
                        <p class="mt-0.5 truncate text-xs text-muted">{{ $application->studentProfile?->user?->email }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($listing)
                            <a href="{{ route('institute.vacancies.show', $encoder->encode($listing->id)) }}" wire:navigate class="truncate font-medium text-ink underline decoration-transparent underline-offset-4 hover:decoration-ink">{{ $listing->title }}</a>
                        @else
                            <p class="truncate font-medium text-ink">—</p>
                        @endif
                        <x-job.facts :listing="$listing" class="mt-0.5 block truncate text-xs text-muted" />
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        @if ($listing?->employer)
                            <a href="{{ route('institute.employers.show', $listing->employer) }}" wire:navigate class="truncate text-ink underline decoration-transparent underline-offset-4 hover:decoration-ink">{{ $employerName }}</a>
                        @else
                            <span class="truncate">{{ $employerName ?: '—' }}</span>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$statusTone">{{ strtoupper($application->status->label()) }}</x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $application->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <button type="button" wire:click="openApplication({{ $application->id }})" class="font-mono text-[11px] text-ink underline underline-offset-4">
                            {{ __('Review') }}
                        </button>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Application') }}" width="max-w-lg">
        @if ($selected)
            <x-application.review-panel
                :selected="$selected"
                :brief="$brief"
                :office-can-act="$officeCanAct"
                :reject-template="$rejectTemplate"
                :offer-starts-on="$offerStartsOn"
                :reject-templates="$rejectTemplates"
            />
        @endif
    </x-portal.drawer>
</div>