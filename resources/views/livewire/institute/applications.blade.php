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
                $profile = $selected->studentProfile;
                $listing = $selected->jobListing;
                $rejectOptions = collect($rejectTemplates)->map(fn ($label, $key) => ['value' => $key, 'label' => $label])->values()->all();
            @endphp
            <div class="space-y-5">
                <div>
                    <p class="text-lg font-semibold text-ink">{{ $profile?->user?->name ?? '—' }}</p>
                    <p class="mt-1 text-sm text-muted">{{ $profile?->user?->email }}</p>
                    <p class="mt-1 font-mono text-xs text-muted">{{ __('Applied :when', ['when' => $selected->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i')]) }}</p>
                </div>

                <dl class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Student ID') }}</dt>
                        <dd class="mt-0.5 text-ink">{{ $profile?->student_id ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Programme') }}</dt>
                        <dd class="mt-0.5 text-ink">{{ $profile?->program?->name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Phone') }}</dt>
                        <dd class="mt-0.5 text-ink">{{ $profile?->phone ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Status') }}</dt>
                        <dd class="mt-0.5 text-ink">{{ $selected->status->label() }}</dd>
                    </div>
                </dl>

                <div>
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Role') }}</p>
                    <p class="mt-1 text-sm font-medium text-ink">{{ $listing?->title }}</p>
                    <p class="text-xs text-muted">{{ $listing?->company_name }} · {{ $listing?->scheduled_hours_per_week }} {{ __('h / week') }}</p>
                </div>

                <div>
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Note') }}</p>
                    <p class="mt-1 text-sm text-ink">{{ filled($selected->note) ? $selected->note : __('No note added.') }}</p>
                </div>

                @if ($brief)
                    <x-application.decision-brief :brief="$brief" />
                    <a href="{{ route('institute.students.show', $profile) }}" wire:navigate class="inline-flex font-mono text-[11px] text-ink underline underline-offset-4">
                        {{ __('Open the full student record') }}
                    </a>
                @endif

                @if ($selected->viewed_at)
                    <p class="text-xs text-muted">{{ __('Opened :when', ['when' => $selected->viewed_at->timezone(config('app.business_timezone'))->format('d M Y, H:i')]) }}</p>
                @endif

                @if ($officeCanAct && ! $selected->status->isTerminal() && $selected->status !== \App\Enums\ApplicationStatus::Offered)
                    <button type="button" wire:click="shortlist({{ $selected->id }})" class="w-full rounded-lg border border-hairline px-4 py-2.5 font-mono text-xs">
                        {{ __('Shortlist') }}
                    </button>

                    <div class="space-y-2 border-t border-hairline pt-4">
                        <x-form.label>{{ __('Reject reason') }}</x-form.label>
                        <x-form.nice-select model="rejectTemplate" :value="$rejectTemplate" :options="$rejectOptions" />
                        <x-form.textarea wire:model="rejectNote" rows="2" placeholder="{{ __('Optional note') }}" />
                        <button type="button" wire:click="reject({{ $selected->id }})" class="w-full rounded-lg border border-hairline px-4 py-2.5 font-mono text-xs">
                            {{ __('Reject') }}
                        </button>
                    </div>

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
                        <button type="button" wire:click="offer({{ $selected->id }})" class="w-full rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper">
                            {{ __('Make offer') }}
                        </button>
                    </div>
                @elseif (! $officeCanAct)
                    <p class="rounded-lg border border-hairline bg-subtle px-3 py-2 text-sm text-muted">{{ __('The employer reviews this application. Your office can see the record, and the hiring actions stay with them.') }}</p>
                @endif
            </div>
        @endif
    </x-portal.drawer>
</div>