<div class="mx-auto max-w-7xl space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Applications & placements') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Everyone who applied to one of your jobs. Open a row to review them, shortlist, reject, or make an offer.') }}</p>
    </div>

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
                <tr class="transition-colors hover:bg-subtle/80" wire:key="employer-application-{{ $application->id }}">
                    <x-ui.data-table-td>
                        @if ($application->studentProfile)
                            <x-ui.entity-link :href="route('employer.candidates.show', $application->studentProfile)" class="font-medium">{{ $application->studentProfile->user?->name ?? '—' }}</x-ui.entity-link>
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
                            <x-ui.entity-link :href="route('employer.jobs.show', $encoder->encode($listing->id))" class="font-medium">{{ $listing->title }}</x-ui.entity-link>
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

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Application') }}" width="max-w-lg">
        @if ($selected)
            @php
                $rejectOptions = collect($rejectTemplates)->map(fn ($label, $key) => ['value' => $key, 'label' => $label])->values()->all();
            @endphp
            <div class="space-y-5">
                <div class="space-y-1">
                    @if ($selected->studentProfile)
                        <x-ui.entity-link :href="route('employer.candidates.show', $selected->studentProfile)" class="text-lg font-semibold">{{ $selected->studentProfile->user?->name ?? '—' }}</x-ui.entity-link>
                    @endif
                    <p class="text-xs text-muted">{{ $selected->jobListing?->title }}</p>
                    <p class="font-mono text-xs text-muted">{{ __('Applied :when', ['when' => $selected->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i')]) }}</p>
                </div>
                <div>
                    <p class="font-mono text-[10px] uppercase text-muted">{{ __('Note') }}</p>
                    <p class="mt-1 text-sm text-ink">{{ filled($selected->note) ? $selected->note : __('No note added.') }}</p>
                </div>
                @if ($brief)
                    <x-application.decision-brief :brief="$brief" />
                @endif
                <p class="text-[11px] text-muted">{{ __('Identity documents and ID numbers are not shown to employers. Class rooms stay with the career office.') }}</p>

                @unless ($selected->status->isTerminal() || $selected->status === \App\Enums\ApplicationStatus::Offered)
                    <button type="button" wire:click="shortlist({{ $selected->id }})" class="w-full rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs">
                        {{ __('Shortlist') }}
                    </button>
                    <x-form.field>
                        <x-form.label>{{ __('Reject reason') }}</x-form.label>
                        <x-form.nice-select model="rejectTemplate" :value="$rejectTemplate" :options="$rejectOptions" />
                        <x-form.textarea wire:model="rejectNote" rows="2" placeholder="{{ __('Optional note') }}" />
                    <button type="button" wire:click="reject({{ $selected->id }})" class="mt-2 w-full rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs">
                        {{ __('Reject') }}
                    </button>
                    </x-form.field>
                    @if ($selected->jobListing?->isFilled())
                        <p class="border-t border-hairline pt-4 text-sm text-muted">{{ __('You cannot send another offer. Every place is already taken.') }}</p>
                    @else
                    <div class="space-y-3 border-t border-hairline pt-4">
                        <x-form.field>
                            <x-form.label>{{ __('Offer weekly hours') }}</x-form.label>
                            <x-form.input type="number" min="1" wire:model="offerHours" />
                            <x-form.error name="offered_hours_per_week" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label>{{ __('Start date') }}</x-form.label>
                            <x-form.date model="offerStartsOn" :value="$offerStartsOn" />
                        </x-form.field>
                        <button type="button" wire:click="offer({{ $selected->id }})" class="w-full rounded-xl bg-ink px-4 py-2.5 font-mono text-xs text-paper">
                            {{ __('Make offer') }}
                        </button>
                    </div>
                    @endif
                @endunless

                @if ($selected->status === \App\Enums\ApplicationStatus::Accepted)
                    <div class="space-y-3 border-t border-hairline pt-4">
                        <p class="text-sm text-ink">{{ __('This person is hired. Rejecting them opens one place. Students can apply again while this role stays published. Pause or close keeps it hidden.') }}</p>
                        <x-form.field>
                            <x-form.label>{{ __('Reject reason') }}</x-form.label>
                            <x-form.nice-select model="rejectTemplate" :value="$rejectTemplate" :options="$rejectOptions" />
                            <x-form.textarea wire:model="rejectNote" rows="2" placeholder="{{ __('Optional note') }}" />
                            <button type="button" wire:click="reject({{ $selected->id }})" class="mt-2 w-full rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs">
                                {{ __('Reject hire') }}
                            </button>
                        </x-form.field>
                    </div>
                @endif
            </div>
        @endif
    </x-portal.drawer>
</div>
