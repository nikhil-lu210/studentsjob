<div class="mx-auto w-full max-w-7xl space-y-6">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0 space-y-1">
            <a href="{{ route('employer.jobs') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">← {{ __('Vacancies') }}</a>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $listing->title }}</h1>
                @if ($listing->isFilled())
                    <x-ui.badge tone="ink">{{ __('Filled') }}</x-ui.badge>
                @endif
                <x-ui.badge :tone="$listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published ? 'ink' : 'subtle'">
                    {{ strtoupper($listing->lifecycle_status->label()) }}
                </x-ui.badge>
            </div>
            <p class="text-sm text-muted">
                {{ $listing->company_name }}
                @if ($listing->location)
                    <span class="opacity-40">·</span> {{ $listing->location }}
                @endif
                @if ($listing->ends_on)
                    <span class="opacity-40">·</span>
                    {{ __('Closes :date', ['date' => $listing->ends_on->format('d M Y')]) }}
                @endif
            </p>
        </div>
        <div class="flex shrink-0 flex-wrap items-center gap-2">
            @if ($listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published)
                <button type="button" wire:click="pause" class="inline-flex rounded-lg border border-hairline bg-paper px-3.5 py-2.5 font-mono text-xs text-ink">{{ __('Pause') }}</button>
            @elseif ($listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Closed)
                <button type="button" wire:click="publish" class="inline-flex rounded-lg border border-hairline bg-paper px-3.5 py-2.5 font-mono text-xs text-ink">{{ __('Publish') }}</button>
            @endif
            @if ($listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Closed)
                <button type="button" wire:click="close" class="inline-flex rounded-lg px-3.5 py-2.5 font-mono text-xs" style="background-color:#b91c1c;color:#ffffff">{{ __('Close') }}</button>
            @endif
            <a href="{{ route('employer.jobs.edit', $hash) }}" wire:navigate class="inline-flex rounded-lg bg-ink px-3.5 py-2.5 font-mono text-xs text-paper">{{ __('Edit') }}</a>
        </div>
    </header>

    @if ($listing->isFilled())
        <x-job.filled-notice :listing="$listing" audience="employer" />
    @endif

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <x-ui.stat :label="__('Applications')" :value="$stats['applications']" />
        <x-ui.stat :label="__('Shortlisted')" :value="$stats['shortlisted']" />
        <x-ui.stat :label="__('Offers')" :value="$stats['offered']" />
        <x-ui.stat :label="__('Accepted')" :value="$stats['accepted']" />
    </div>

    <section class="rounded-2xl border border-hairline bg-paper px-5 py-4 text-sm text-muted shadow-card">
        <p>
            <x-job.facts :listing="$listing" />
            <span class="opacity-40">·</span>
            {{ $listing->sector?->name ?? __('No sector') }}
            <span class="opacity-40">·</span>
            {{ __(':hired of :places hired', ['hired' => $listing->hiredCount(), 'places' => $listing->positions_to_fill]) }}
        </p>
        @if ($listing->description)
            <p class="mt-3 whitespace-pre-wrap leading-relaxed text-ink">{{ $listing->description }}</p>
        @endif
        <x-job.skills-list :listing="$listing" class="mt-4" />
    </section>

    <section class="space-y-3">
        <div>
            <h2 class="text-sm font-semibold text-ink">{{ __('People who applied') }}</h2>
            <p class="mt-1 text-sm text-muted">
                {{ __('Applicants who currently pass every hard constraint are ranked with the same score as the student recommendations page: :skills% skills and :preferences% preferences. Documents approval is a label only. It never overrides a hard constraint.', ['skills' => $skillsPercent, 'preferences' => $preferencesPercent]) }}
            </p>
            <p class="mt-1 text-sm text-muted">
                @if ($listing->isFilled())
                    {{ __('Open Review to look at a student or turn an application down. You cannot send another offer.') }}
                @else
                    {{ __('Open Review to shortlist a student, turn them down, or send an offer.') }}
                @endif
            </p>
        </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$applicants"
        :search-placeholder="__('Search by student name')"
        :empty-title="__('No eligible applicants in this list')"
        :empty-description="__('Choose another status, clear the search, or look at applicants who no longer pass a hard constraint.')"
    >
        <x-slot:filters>
            <div class="inline-flex max-w-full flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                <button
                    type="button"
                    wire:click="$set('filter', 'all')"
                    @class([
                        'rounded-md px-3 py-1.5 font-mono text-[11px] transition-colors',
                        'bg-ink text-paper' => $filter === 'all',
                        'text-muted hover:text-ink' => $filter !== 'all',
                    ])
                >{{ __('All') }}</button>
                @foreach ($statuses as $status)
                    <button
                        type="button"
                        wire:click="$set('filter', '{{ $status->value }}')"
                        @class([
                            'rounded-md px-3 py-1.5 font-mono text-[11px] transition-colors',
                            'bg-ink text-paper' => $filter === $status->value,
                            'text-muted hover:text-ink' => $filter !== $status->value,
                        ])
                    >{{ $status->label() }}</button>
                @endforeach
            </div>
        </x-slot:filters>

        <x-slot:head>
            <x-ui.data-table-th width="22%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="18%">{{ __('Studies') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Match') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Allowed hours') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="10%"></x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($applicants as $applicant)
                @php
                    $statusTone = match ($applicant->status) {
                        \App\Enums\ApplicationStatus::Accepted,
                        \App\Enums\ApplicationStatus::Offered => 'ink',
                        \App\Enums\ApplicationStatus::Shortlisted,
                        \App\Enums\ApplicationStatus::Viewed => 'default',
                        default => 'subtle',
                    };
                @endphp
                <tr class="transition-colors hover:bg-subtle" wire:key="applicant-{{ $applicant->id }}" data-test="ranked-applicant-{{ $applicant->id }}">
                    <x-ui.data-table-td>
                        @if ($applicant->studentProfile)
                            <x-ui.entity-link :href="route('employer.candidates.show', $applicant->studentProfile)" class="font-medium">{{ $applicant->studentProfile->user?->name ?? '—' }}</x-ui.entity-link>
                        @else
                            <p class="font-medium text-ink">—</p>
                        @endif
                        <p class="mt-1">
                            <x-ui.badge :tone="$applicant->documents_verified ? 'ink' : 'subtle'">{{ $applicant->documents_label }}</x-ui.badge>
                        </p>
                        @if ($applicant->study['institution'] ?? null)
                            <p class="mt-1">
                                @if ($applicant->study['institutionUrl'])
                                    <x-ui.entity-link :href="$applicant->study['institutionUrl']" class="text-xs">{{ $applicant->study['institution'] }}</x-ui.entity-link>
                                @else
                                    <span class="text-xs text-ink">{{ $applicant->study['institution'] }}</span>
                                @endif
                            </p>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <p class="text-sm text-ink">{{ $applicant->study['programme'] ?? __('Programme not set') }}</p>
                        <p class="mt-1 text-xs text-muted">{{ $applicant->study['semester'] ?? __('Semester not set') }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <p class="font-mono text-sm text-ink">{{ number_format((float) $applicant->ranking_score, 0) }}</p>
                        <p class="mt-1 text-xs text-muted">{{ $applicant->ranking_reason }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="whitespace-nowrap font-mono text-xs text-ink">{{ $applicant->study['hours'] ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$statusTone">{{ $applicant->status->label() }}</x-ui.badge>
                        <p class="mt-1 whitespace-nowrap font-mono text-[11px] text-muted">{{ $applicant->created_at?->timezone(config('app.business_timezone'))->format('j M Y') ?? '—' }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action
                            type="button"
                            wire:click="openSummary({{ $applicant->id }})"
                        >{{ __('Review') }}</x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
    </section>

    <section class="space-y-3">
        <div>
            <h2 class="text-sm font-semibold text-ink">{{ __('No longer eligible') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __('These applicants no longer pass a hard constraint. They are shown with the reason and are never ranked above eligible applicants.') }}</p>
        </div>

        @forelse ($ineligibleApplicants as $applicant)
            <article
                class="rounded-2xl border border-hairline bg-paper p-5 shadow-soft"
                data-test="ineligible-applicant-{{ $applicant->id }}"
                wire:key="ineligible-applicant-{{ $applicant->id }}"
            >
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0 space-y-1">
                        @if ($applicant->studentProfile)
                            <x-ui.entity-link :href="route('employer.candidates.show', $applicant->studentProfile)" class="font-medium">{{ $applicant->studentProfile->user?->name ?? '—' }}</x-ui.entity-link>
                        @else
                            <p class="font-medium text-ink">—</p>
                        @endif
                        <p>
                            <x-ui.badge :tone="$applicant->documents_verified ? 'ink' : 'subtle'">{{ $applicant->documents_label }}</x-ui.badge>
                            <x-ui.badge tone="subtle">{{ $applicant->status->label() }}</x-ui.badge>
                        </p>
                        <p class="text-sm text-muted">{{ $applicant->ranking_reason }}</p>
                    </div>
                    <x-ui.data-table-action
                        type="button"
                        wire:click="openSummary({{ $applicant->id }})"
                    >{{ __('Review') }}</x-ui.data-table-action>
                </div>
            </article>
        @empty
            <p class="text-sm text-muted">{{ __('Every applicant in this list currently passes the hard constraints.') }}</p>
        @endforelse
    </section>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Review applicant') }}">
        @if ($selected)
            @php
                $rejectOptions = collect($rejectTemplates)->map(fn ($label, $key) => ['value' => $key, 'label' => $label])->values()->all();
            @endphp
            <div class="space-y-5 p-1">
                <div class="space-y-1">
                    <p class="text-lg font-semibold text-ink">{{ $selected->studentProfile?->user?->name }}</p>
                    @if ($selected->study['institution'] ?? null)
                        <p class="text-sm text-ink">{{ $selected->study['institution'] }}</p>
                    @endif
                    <p class="text-sm text-muted">
                        {{ $selected->study['programme'] ?? __('Programme not set') }}
                        <span class="opacity-40">·</span>
                        {{ $selected->study['semester'] ?? __('Semester not set') }}
                    </p>
                    <p class="text-sm text-ink">{{ __('Can work') }}: {{ $selected->study['hours'] ?? '—' }}</p>
                    <p class="text-sm text-muted">{{ __('Application') }}: {{ $selected->status->label() }}</p>
                </div>
                <div>
                    <p class="font-mono text-[10px] uppercase text-muted">{{ __('Note') }}</p>
                    <p class="mt-1 text-sm text-ink">{{ filled($selected->note) ? $selected->note : __('No note added.') }}</p>
                </div>
                @if ($brief)
                    <x-application.decision-brief :brief="$brief" />
                @endif
                <p class="text-xs text-muted">{{ __('Passport and ID numbers stay hidden. Class rooms stay with the career office.') }}</p>

                @unless ($selected->status->isTerminal() || $selected->status === \App\Enums\ApplicationStatus::Offered)
                    <button
                        type="button"
                        wire:click="shortlist({{ $selected->id }})"
                        class="w-full rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs"
                    >
                        {{ __('Shortlist') }}
                    </button>

                    <x-form.field>
                        <x-form.label>{{ __('Reject reason') }}</x-form.label>
                        <x-form.nice-select
                            model="rejectTemplate"
                            :value="$rejectTemplate"
                            :options="$rejectOptions"
                        />
                        <x-form.textarea wire:model="rejectNote" rows="2" placeholder="{{ __('Optional note') }}" />
                        <button
                            type="button"
                            wire:click="reject({{ $selected->id }})"
                            class="mt-2 w-full rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs"
                        >
                            {{ __('Reject') }}
                        </button>
                    </x-form.field>

                    @if ($listing->isFilled())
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
                            <x-form.error name="offer_starts_on" />
                        </x-form.field>
                        <button
                            type="button"
                            wire:click="offer({{ $selected->id }})"
                            class="w-full rounded-xl bg-ink px-4 py-2.5 font-mono text-xs text-paper"
                        >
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
                            <x-form.nice-select
                                model="rejectTemplate"
                                :value="$rejectTemplate"
                                :options="$rejectOptions"
                            />
                            <x-form.textarea wire:model="rejectNote" rows="2" placeholder="{{ __('Optional note') }}" />
                            <button
                                type="button"
                                wire:click="reject({{ $selected->id }})"
                                class="mt-2 w-full rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs"
                            >
                                {{ __('Reject hire') }}
                            </button>
                        </x-form.field>
                    </div>
                @endif
            </div>
        @endif
    </x-portal.drawer>
</div>