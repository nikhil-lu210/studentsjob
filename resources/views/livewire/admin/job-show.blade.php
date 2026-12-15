<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ route('admin.jobs') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('← All jobs') }}</a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $listing->title }}</h1>
                <x-ui.badge :tone="$listing->lifecycle_status?->value === 'published' ? 'ink' : 'subtle'">{{ $listing->lifecycle_status?->label() }}</x-ui.badge>
            </div>
            <p class="mt-1.5 text-sm text-muted">
                <x-job.facts :listing="$listing" />
                @if ($listing->location)
                    <span class="opacity-40">·</span> {{ $listing->location }}
                @endif
            </p>
        </div>
        @if ($listing->is_published)
            <button type="button" wire:click="unpublish" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Unpublish') }}</button>
        @endif
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <x-ui.card>
            <h2 class="text-sm font-semibold text-ink">{{ __('Listing') }}</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Employer') }}</dt>
                    <dd class="mt-1 text-sm text-ink">
                        @if ($listing->employer)
                            <x-ui.entity-link :href="route('admin.employers.show', $listing->employer)">{{ $listing->company_name ?: $listing->employer->company_name }}</x-ui.entity-link>
                        @else
                            {{ $listing->company_name ?: '—' }}
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Institute') }}</dt>
                    <dd class="mt-1 text-sm text-ink">
                        @if ($listing->postedByInstitution)
                            <x-ui.entity-link :href="route('admin.institutes.show', $listing->postedByInstitution)">{{ $listing->postedByInstitution->name }}</x-ui.entity-link>
                        @else
                            —
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Positions') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ (int) $listing->positions_to_fill }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Ends') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $listing->ends_on?->timezone(config('app.business_timezone'))->format('j M Y') ?? __('Open ended') }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Sector') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $listing->sector?->name ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Hired') }}</dt>
                    <dd class="mt-1">
                        <button type="button" wire:click="openApplications(true)" class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink">{{ $hiredCount }}</button>
                    </dd>
                </div>
            </dl>
            @if ($listing->summary)
                <p class="mt-4 text-sm text-muted">{{ $listing->summary }}</p>
            @endif
        </x-ui.card>
        <x-ui.card>
            <h2 class="text-sm font-semibold text-ink">{{ __('Applications') }}</h2>
            <p class="mt-3 text-sm text-muted">{{ __('Every application to this job, from every institute.') }}</p>
            <button
                type="button"
                wire:click="openApplications"
                class="mt-4 inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-3 py-1.5 font-mono text-sm text-ink transition-colors hover:border-ink"
            >{{ $applicationCount }}</button>
        </x-ui.card>
    </div>

    @include('livewire.admin.partials.application-stats-modals')
</div>
