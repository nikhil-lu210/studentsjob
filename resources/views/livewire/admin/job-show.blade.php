@php
    $responsibilities = $listing->responsibilities ?? [];
    $requirements = $listing->requirements ?? [];
    $days = collect($listing->work_days ?? [])->filter()->implode(', ');
@endphp

<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ route('admin.jobs', ['filter' => 'published']) }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('← Vacancies') }}</a>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $listing->title }}</h1>
                <x-ui.badge :tone="$listing->lifecycle_status?->value === 'published' ? 'ink' : 'subtle'">{{ strtoupper($listing->lifecycle_status?->label() ?? '') }}</x-ui.badge>
                @if ($listing->isFilled())
                    <x-ui.badge tone="subtle">{{ __('Filled') }}</x-ui.badge>
                @endif
                @if ($listing->reports->isNotEmpty())
                    <x-ui.badge tone="ink">{{ __('Reported') }} ×{{ $listing->reports->count() }}</x-ui.badge>
                @endif
            </div>
            <p class="mt-1.5 text-sm text-ink">
                @if ($listing->employer)
                    <x-ui.entity-link :href="route('admin.employers.show', $listing->employer)">{{ $listing->company_name ?: $listing->employer->company_name }}</x-ui.entity-link>
                @else
                    {{ $listing->company_name ?: '—' }}
                @endif
                @if ($listing->postedByInstitution)
                    <span class="text-muted">·</span>
                    <x-ui.entity-link :href="route('admin.institutes.show', $listing->postedByInstitution)">{{ $listing->postedByInstitution->name }}</x-ui.entity-link>
                @endif
            </p>
            <p class="mt-1 text-sm text-muted">
                <x-job.facts :listing="$listing" />
                @if ($listing->location)
                    <span class="opacity-40">·</span> {{ $listing->location }}
                @endif
                <span class="opacity-40">·</span>
                {{ __(':hired of :places hired', ['hired' => $hiredCount, 'places' => $listing->positions_to_fill]) }}
            </p>
        </div>
        @if ($listing->is_published)
            <button type="button" wire:click="unpublish" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Unpublish') }}</button>
        @endif
    </div>

    @if ($listing->isFilled())
        <x-job.filled-notice :listing="$listing" audience="institute" />
    @endif

    <div class="flex flex-wrap gap-1 border-b border-hairline">
        @foreach (['listing' => __('Listing'), 'applications' => __('Applications')] as $key => $label)
            <button
                type="button"
                wire:click="showTab('{{ $key }}')"
                @class([
                    '-mb-px border-b-2 px-3 py-2 text-sm transition-colors',
                    'border-ink font-medium text-ink' => $tab === $key,
                    'border-transparent text-muted hover:text-ink' => $tab !== $key,
                ])
            >{{ $label }}@if ($key === 'applications') <span class="font-mono text-xs text-muted">{{ $applicationCount }}</span>@endif</button>
        @endforeach
    </div>

    @if ($tab === 'listing')
        <div class="grid gap-4 lg:grid-cols-2">
            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Role') }}</h2>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Sector') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $listing->sector?->name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Pay') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $listing->payLabel() }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Positions') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ (int) $listing->positions_to_fill }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Hired') }}</dt>
                        <dd class="mt-1">
                            <button type="button" wire:click="openApplications(true)" class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink">{{ $hiredCount }}</button>
                        </dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Work days') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $days !== '' ? $days : '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Hours') }}</dt>
                        <dd class="mt-1 text-sm text-ink">
                            {{ $listing->work_starts_at ? \Illuminate\Support\Str::substr((string) $listing->work_starts_at, 0, 5) : '—' }}
                            –
                            {{ $listing->work_ends_at ? \Illuminate\Support\Str::substr((string) $listing->work_ends_at, 0, 5) : '—' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Starts') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $listing->starts_on?->format('d M Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Deadline') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $listing->ends_on?->format('d M Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Created') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $listing->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Published') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $listing->published_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Posted by') }}</dt>
                        <dd class="mt-1 text-sm text-ink">{{ $listing->creator?->name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Applications') }}</dt>
                        <dd class="mt-1">
                            <button type="button" wire:click="openApplications" class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink">{{ $applicationCount }}</button>
                        </dd>
                    </div>
                </dl>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Description') }}</h2>
                @if ($listing->summary)
                    <p class="mt-4 text-sm text-ink">{{ $listing->summary }}</p>
                @endif
                @if ($listing->description)
                    <p class="mt-3 whitespace-pre-wrap text-sm leading-relaxed text-ink">{{ $listing->description }}</p>
                @endif
                <x-job.skills-list :listing="$listing" class="mt-4" />
                @if ($responsibilities !== [])
                    <p class="mt-4 font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Responsibilities') }}</p>
                    <ul class="mt-2 list-disc space-y-1 pl-4 text-sm text-ink">
                        @foreach ($responsibilities as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif
                @if ($requirements !== [])
                    <p class="mt-4 font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Requirements') }}</p>
                    <ul class="mt-2 list-disc space-y-1 pl-4 text-sm text-ink">
                        @foreach ($requirements as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif
                @if (! $listing->summary && ! $listing->description && $responsibilities === [] && $requirements === [])
                    <p class="mt-4 text-sm text-muted">{{ __('No description added.') }}</p>
                @endif
            </x-ui.card>
        </div>

        @if ($listing->reports->isNotEmpty())
            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Reports') }}</h2>
                <ul class="mt-4 divide-y divide-hairline">
                    @foreach ($listing->reports as $report)
                        <li class="py-3 first:pt-0 last:pb-0">
                            <p class="text-sm text-ink">{{ $report->reason }}</p>
                            <p class="mt-0.5 text-xs text-muted">{{ $report->user?->name ?: __('Student') }} · {{ $report->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') }}</p>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        @endif
    @else
        <x-ui.card :padding="false">
            <div class="flex items-center justify-between gap-3 px-5 py-4 sm:px-6">
                <h2 class="text-sm font-semibold text-ink">{{ __('Applications') }}</h2>
                <button type="button" wire:click="openApplications" class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink">{{ $applicationCount }}</button>
            </div>
            @if ($applications->isEmpty())
                <p class="border-t border-hairline px-5 py-4 text-sm text-muted sm:px-6">{{ __('No applications yet.') }}</p>
            @else
                <div class="overflow-x-auto border-t border-hairline">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-subtle font-mono text-[10px] uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-5 py-3 font-medium sm:px-6">{{ __('Student') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Institute') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Status') }}</th>
                                <th class="px-5 py-3 font-medium sm:px-6">{{ __('Applied') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($applications as $application)
                                <tr wire:key="admin-job-app-{{ $application->id }}">
                                    <td class="px-5 py-3 sm:px-6">
                                        @if ($application->studentProfile)
                                            <x-ui.entity-link :href="route('admin.students.show', $application->studentProfile)" class="text-sm font-medium">{{ $application->studentProfile->user?->name ?: '—' }}</x-ui.entity-link>
                                            <p class="mt-0.5 text-xs text-muted">{{ $application->studentProfile->program?->name }}</p>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($application->studentProfile?->institution)
                                            <x-ui.entity-link :href="route('admin.institutes.show', $application->studentProfile->institution)" class="text-sm">{{ $application->studentProfile->institution->name }}</x-ui.entity-link>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-4 py-3"><x-ui.badge tone="subtle">{{ $application->status?->label() }}</x-ui.badge></td>
                                    <td class="px-5 py-3 font-mono text-xs text-muted sm:px-6">{{ $application->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-ui.card>
    @endif

    @include('livewire.admin.partials.application-stats-modals')
</div>
