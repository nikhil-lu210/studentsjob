<div class="mx-auto w-full max-w-5xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <span class="font-mono text-xs uppercase tracking-wider text-muted">{{ __('Your listing') }}</span>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ $listing->title }}</h1>
            <p class="mt-1.5 text-sm text-muted">
                {{ __('Applicants') }} · {{ $listing->scheduled_hours_per_week }}{{ __('h / week') }}
            </p>
        </div>
        <a href="{{ route('employer.jobs') }}" wire:navigate class="font-mono text-xs underline underline-offset-4">
            {{ __('Back to jobs') }}
        </a>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$applicants"
        :search-placeholder="__('Search applicant name or email…')"
        :empty-title="__('No applicants in this filter')"
        :empty-description="__('Try another pipeline status or clear search.')"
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
                    >{{ strtoupper($status->label()) }}</button>
                @endforeach
            </div>
        </x-slot:filters>

        <x-slot:head>
            <x-ui.data-table-th width="32%">{{ __('Name') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Status group') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Pipeline') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="24%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($applicants as $applicant)
                <tr class="transition-colors hover:bg-subtle" wire:key="applicant-{{ $applicant->id }}">
                    <x-ui.data-table-td>
                        <button type="button" wire:click="openSummary({{ $applicant->id }})" class="truncate font-medium text-ink underline decoration-transparent underline-offset-4 hover:decoration-ink">{{ $applicant->studentProfile?->user?->name }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="text-xs">{{ $applicant->studentProfile?->student_status?->value ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge tone="subtle">{{ strtoupper($applicant->status->label()) }}</x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action
                            type="button"
                            wire:click="openSummary({{ $applicant->id }})"
                        >{{ __('Summary') }}</x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Applicant summary') }}">
        @if ($selected)
            @php
                $rejectOptions = collect($rejectTemplates)->map(fn ($label, $key) => ['value' => $key, 'label' => $label])->values()->all();
            @endphp
            <div class="space-y-5 p-1">
                <div class="space-y-1">
                    <p class="text-lg font-semibold text-ink">{{ $selected->studentProfile?->user?->name }}</p>
                    <p class="text-xs text-muted">{{ __('Status group') }}: {{ $selected->studentProfile?->student_status?->value }}</p>
                    <p class="text-xs text-muted">{{ __('Pipeline') }}: {{ $selected->status->label() }}</p>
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
                @endunless
            </div>
        @endif
    </x-portal.drawer>
</div>