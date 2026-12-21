<div class="mx-auto w-full max-w-6xl space-y-6">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0 space-y-1">
            <a href="{{ route('institute.vacancies') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">← {{ __('Vacancies') }}</a>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $listing->title }}</h1>
                @if ($listing->isFilled())
                    <x-ui.badge tone="ink">{{ __('Filled') }}</x-ui.badge>
                @endif
                <x-ui.badge :tone="$listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published ? 'ink' : 'subtle'">
                    {{ strtoupper($listing->lifecycle_status->label()) }}
                </x-ui.badge>
                @if ($showUnregistered)
                    <x-ui.badge tone="subtle">{{ __('Not registered in portal') }}</x-ui.badge>
                @endif
            </div>
            <p class="text-sm text-muted">
                @if ($listing->employer)
                    <x-ui.entity-link :href="route('institute.employers.show', $listing->employer)">{{ $listing->company_name }}</x-ui.entity-link>
                @else
                    {{ $listing->company_name }}
                @endif
                @if ($listing->location)
                    <span class="opacity-40">·</span> {{ $listing->location }}
                @endif
                <span class="opacity-40">·</span>
                {{ __('Posted by :name', ['name' => $listing->creator?->name ?? '—']) }}
                @if ($listing->ends_on)
                    <span class="opacity-40">·</span>
                    {{ __('Closes :date', ['date' => $listing->ends_on->format('d M Y')]) }}
                @endif
            </p>
        </div>
        <div class="flex shrink-0 flex-wrap items-center gap-2">
            @if ($canUnpublish)
                <button type="button" wire:click="unpublish" class="inline-flex rounded-lg px-3.5 py-2.5 font-mono text-xs" style="background-color:#b91c1c;color:#ffffff">{{ __('Unpublish') }}</button>
            @endif
            @if ($canEdit)
                <a href="{{ route('institute.vacancies.edit', $hash) }}" wire:navigate class="inline-flex shrink-0 rounded-lg bg-ink px-3.5 py-2.5 font-mono text-xs text-paper">{{ __('Edit') }}</a>
            @endif
        </div>
    </header>

    @if ($listing->isFilled())
        <x-job.filled-notice :listing="$listing" audience="institute" />
    @endif

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <x-ui.stat :label="__('Applications')" :value="$stats['applications']" />
        <x-ui.stat :label="__('Viewed')" :value="$stats['viewed']" :hint="__('Opened by the employer')" />
        <x-ui.stat :label="__('Shortlisted')" :value="$stats['shortlisted']" />
        <x-ui.stat :label="__('Offers')" :value="$stats['offered']" />
        <x-ui.stat :label="__('Accepted')" :value="$stats['accepted']" class="col-span-2 sm:col-span-1" />
    </div>

    <section class="rounded-2xl border border-hairline bg-paper px-5 py-4 text-sm text-muted">
        <p>
            <x-job.facts :listing="$listing" />
            <span class="opacity-40">·</span>
            {{ $listing->sector?->name ?? __('No sector') }}
            <span class="opacity-40">·</span>
            {{ __(':hired of :places hired', ['hired' => $listing->hiredCount(), 'places' => $listing->positions_to_fill]) }}
            <span class="opacity-40">·</span>
            {{ $listing->work_starts_at ? \Illuminate\Support\Str::substr((string) $listing->work_starts_at, 0, 5) : '—' }}
            –
            {{ $listing->work_ends_at ? \Illuminate\Support\Str::substr((string) $listing->work_ends_at, 0, 5) : '—' }}
        </p>
        @if ($listing->description)
            <p class="mt-3 whitespace-pre-wrap leading-relaxed text-ink">{{ $listing->description }}</p>
        @endif
        <x-job.skills-list :listing="$listing" class="mt-4" />
    </section>

    <section class="space-y-3">
        <h2 class="text-sm font-semibold text-ink">{{ __('Applications') }}</h2>

        <x-ui.data-table
            class="w-full"
            :paginator="$applications"
            :search-placeholder="__('Search student name or email')"
            :empty-title="__('No applications yet')"
            :empty-description="__('Students who apply to this vacancy will appear here.')"
        >
            <x-slot:filters>
                <div class="inline-flex max-w-full flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                    <button
                        type="button"
                        wire:click="$set('filter', 'all')"
                        @class([
                            'rounded-md px-2.5 py-1.5 font-mono text-[10px] transition-colors',
                            'bg-ink text-paper' => $filter === 'all',
                            'text-muted hover:text-ink' => $filter !== 'all',
                        ])
                    >{{ __('All') }}</button>
                    @foreach ($statuses as $status)
                        <button
                            type="button"
                            wire:click="$set('filter', '{{ $status->value }}')"
                            @class([
                                'rounded-md px-2.5 py-1.5 font-mono text-[10px] transition-colors',
                                'bg-ink text-paper' => $filter === $status->value,
                                'text-muted hover:text-ink' => $filter !== $status->value,
                            ])
                        >{{ strtoupper($status->label()) }}</button>
                    @endforeach
                </div>
            </x-slot:filters>

            <x-slot:head>
                <x-ui.data-table-th width="28%">{{ __('Student') }}</x-ui.data-table-th>
                <x-ui.data-table-th width="16%">{{ __('Status') }}</x-ui.data-table-th>
                <x-ui.data-table-th width="16%">{{ __('Applied') }}</x-ui.data-table-th>
                <x-ui.data-table-th>{{ __('Note') }}</x-ui.data-table-th>
                <x-ui.data-table-th width="10%"></x-ui.data-table-th>
            </x-slot:head>

            <x-slot:body>
                @foreach ($applications as $application)
                    @php
                        $statusTone = match ($application->status) {
                            \App\Enums\ApplicationStatus::Accepted,
                            \App\Enums\ApplicationStatus::Offered => 'ink',
                            \App\Enums\ApplicationStatus::Shortlisted,
                            \App\Enums\ApplicationStatus::Viewed => 'default',
                            default => 'subtle',
                        };
                    @endphp
                    <tr class="transition-colors hover:bg-subtle/80" wire:key="vacancy-app-{{ $application->id }}">
                        <x-ui.data-table-td>
                            @if ($application->studentProfile)
                                <x-ui.entity-link :href="route('institute.students.show', $application->studentProfile)" class="font-medium">{{ $application->studentProfile->user?->name ?? '—' }}</x-ui.entity-link>
                            @else
                                <p class="font-medium text-ink">—</p>
                            @endif
                            <p class="mt-0.5 truncate text-xs text-muted">{{ $application->studentProfile?->user?->email }}</p>
                        </x-ui.data-table-td>
                        <x-ui.data-table-td>
                            <x-ui.badge :tone="$statusTone">{{ strtoupper($application->status->label()) }}</x-ui.badge>
                        </x-ui.data-table-td>
                        <x-ui.data-table-td muted>
                            <span class="font-mono text-xs">{{ $application->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') ?? '—' }}</span>
                        </x-ui.data-table-td>
                        <x-ui.data-table-td muted>
                            <p class="line-clamp-2 text-xs">{{ $application->note ?: '—' }}</p>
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
    </section>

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
