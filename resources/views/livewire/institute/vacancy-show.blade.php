<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('institute.vacancies') }}" wire:navigate class="text-xs font-mono text-muted underline underline-offset-4">← {{ __('Back to vacancies') }}</a>
        <div class="flex flex-wrap gap-2">
            @if ($canEdit)
                <a href="{{ route('institute.vacancies.edit', $hash) }}" wire:navigate class="px-3.5 py-2 text-xs font-mono border border-hairline rounded-lg">{{ __('Edit') }}</a>
            @endif
        </div>
    </div>

    <x-ui.card class="space-y-4">
        <div class="flex flex-wrap items-center gap-2">
            <x-ui.badge tone="subtle">{{ strtoupper($listing->lifecycle_status->label()) }}</x-ui.badge>
            @if ($listing->posted_by_institution_id)
                <x-ui.badge tone="ink">{{ __('Posted by Career Office') }}</x-ui.badge>
            @endif
        </div>
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $listing->title }}</h1>
            <p class="mt-1 text-sm text-muted">{{ $listing->company_name }} · {{ $listing->location }}</p>
        </div>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Sector') }}</dt>
                <dd class="mt-0.5 text-ink">{{ $listing->sector?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Type') }}</dt>
                <dd class="mt-0.5 text-ink">{{ $listing->employment_type?->label() ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Hours / week') }}</dt>
                <dd class="mt-0.5 text-ink">{{ $listing->scheduled_hours_per_week ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Deadline') }}</dt>
                <dd class="mt-0.5 text-ink">{{ $listing->ends_on?->toDateString() ?? '—' }}</dd>
            </div>
        </dl>
        <div class="border-t border-hairline pt-4">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted mb-2">{{ __('Description') }}</p>
            <p class="text-sm text-ink/90 leading-relaxed whitespace-pre-wrap">{{ $listing->description }}</p>
        </div>
    </x-ui.card>
</div>
