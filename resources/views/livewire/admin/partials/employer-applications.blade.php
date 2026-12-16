<div class="space-y-3">
    <p class="text-sm text-muted">{{ __('Everyone who applied to one of this employer’s jobs.') }}</p>
    <x-ui.data-table
        :paginator="$applications"
        :search-placeholder="__('Student, student ID, or job title')"
        :empty-title="__('No applications yet')"
        :empty-description="__('Try another status filter or clear your search.')"
    >
        <x-slot:filters>
            <div class="inline-flex max-w-full flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All'), 'pending' => __('Pending')] + collect(\App\Enums\ApplicationStatus::cases())->mapWithKeys(fn ($status) => [$status->value => strtoupper($status->label())])->all() as $key => $label)
                    <button
                        type="button"
                        wire:click="$set('applicationFilter', '{{ $key }}')"
                        @class([
                            'rounded-md px-2.5 py-1.5 font-mono text-[10px] transition-colors',
                            'bg-ink text-paper' => $applicationFilter === $key,
                            'text-muted hover:text-ink' => $applicationFilter !== $key,
                        ])
                    >{{ $label }}</button>
                @endforeach
            </div>
        </x-slot:filters>

        <x-slot:head>
            <x-ui.data-table-th width="28%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="28%">{{ __('Role / job') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="18%">{{ __('Applied') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%"></x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($applications as $application)
                @php
                    $listing = $application->jobListing;
                    $statusTone = match ($application->status) {
                        \App\Enums\ApplicationStatus::Accepted,
                        \App\Enums\ApplicationStatus::Offered => 'ink',
                        \App\Enums\ApplicationStatus::Shortlisted,
                        \App\Enums\ApplicationStatus::Viewed => 'default',
                        default => 'subtle',
                    };
                @endphp
                <tr class="transition-colors hover:bg-subtle/80" wire:key="admin-employer-application-{{ $application->id }}">
                    <x-ui.data-table-td>
                        @if ($application->studentProfile)
                            <x-ui.entity-link :href="route('admin.students.show', $application->studentProfile)" class="font-medium">{{ $application->studentProfile->user?->name ?? '—' }}</x-ui.entity-link>
                        @else
                            <p class="font-medium text-ink">—</p>
                        @endif
                        @if ($application->study['institution'] ?? null)
                            <p class="mt-0.5">
                                @if ($application->study['institutionUrl'])
                                    <x-ui.entity-link :href="$application->study['institutionUrl']">{{ $application->study['institution'] }}</x-ui.entity-link>
                                @else
                                    <span class="text-sm text-ink">{{ $application->study['institution'] }}</span>
                                @endif
                            </p>
                        @endif
                        <p class="mt-0.5 text-xs text-muted">
                            {{ $application->study['programme'] ?? __('Programme not set') }}
                            <span class="opacity-40">·</span>
                            {{ $application->study['semester'] ?? __('Semester not set') }}
                        </p>
                        <p class="mt-0.5 font-mono text-[11px] text-ink">{{ $application->study['hours'] ?? '' }}</p>
                        <p class="mt-0.5 truncate font-mono text-[11px] text-muted">{{ $application->studentProfile?->student_id ?: '—' }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($listing)
                            <x-ui.entity-link :href="route('admin.jobs.show', $encoder->encode($listing->id))" class="font-medium">{{ $listing->title }}</x-ui.entity-link>
                        @else
                            <p class="font-medium text-ink">—</p>
                        @endif
                        <x-job.facts :listing="$listing" class="mt-0.5 block truncate text-xs text-muted" />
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

    <x-portal.drawer wire:model="applicationOpen" title="{{ __('Application') }}" width="max-w-lg">
        @if ($selectedApplication)
            <div class="space-y-5">
                <div class="space-y-1">
                    @if ($selectedApplication->studentProfile)
                        <x-ui.entity-link :href="route('admin.students.show', $selectedApplication->studentProfile)" class="text-lg font-semibold">{{ $selectedApplication->studentProfile->user?->name ?? '—' }}</x-ui.entity-link>
                    @endif
                    @if ($selectedApplication->jobListing)
                        <x-ui.entity-link :href="route('admin.jobs.show', $encoder->encode($selectedApplication->jobListing->id))" class="text-xs">{{ $selectedApplication->jobListing->title }}</x-ui.entity-link>
                    @endif
                    <p class="font-mono text-xs text-muted">{{ __('Applied :when', ['when' => $selectedApplication->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i')]) }}</p>
                </div>
                <div>
                    <p class="font-mono text-[10px] uppercase text-muted">{{ __('Note') }}</p>
                    <p class="mt-1 text-sm text-ink">{{ filled($selectedApplication->note) ? $selectedApplication->note : __('No note added.') }}</p>
                </div>
                @if ($applicationBrief)
                    <x-application.decision-brief :brief="$applicationBrief" />
                @endif
            </div>
        @endif
    </x-portal.drawer>
</div>
