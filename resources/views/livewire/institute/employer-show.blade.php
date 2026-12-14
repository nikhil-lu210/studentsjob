<div class="mx-auto w-full max-w-6xl space-y-6">
    <header class="space-y-1">
        <a href="{{ route('institute.employers') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">← {{ __('Employers') }}</a>
        <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $employer->company_name }}</h1>
            <x-ui.badge :tone="$employer->approval_status === \App\Enums\EmployerApprovalStatus::Approved ? 'ink' : 'subtle'">
                {{ strtoupper($employer->approval_status->label()) }}
            </x-ui.badge>
        </div>
        <p class="text-sm text-muted">{{ $employer->user?->name }}</p>
    </header>

    <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-hairline bg-paper px-4 py-3">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Email') }}</p>
            <p class="mt-1 truncate text-sm text-ink">{{ $employer->user?->email ?: '—' }}</p>
        </div>
        <div class="rounded-xl border border-hairline bg-paper px-4 py-3">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Phone') }}</p>
            <p class="mt-1 text-sm text-ink">{{ $employer->phone ?: '—' }}</p>
        </div>
        <div class="rounded-xl border border-hairline bg-paper px-4 py-3">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Registration') }}</p>
            <p class="mt-1 text-sm text-ink">{{ $employer->registration_id ?: '—' }}</p>
        </div>
        <div class="rounded-xl border border-hairline bg-paper px-4 py-3">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Partnership') }}</p>
            <p class="mt-1 text-sm text-ink">{{ $partnership ? ucfirst($partnership->status->value) : __('No partnership') }}</p>
        </div>
    </section>

    <section class="space-y-3">
        <h2 class="text-sm font-semibold text-ink">{{ __('Their vacancies') }}</h2>
        <div class="overflow-hidden rounded-2xl border border-hairline bg-paper">
            @forelse ($listings as $listing)
                <a
                    href="{{ route('institute.vacancies.show', $encoder->encode($listing->id)) }}"
                    wire:navigate
                    class="flex items-center justify-between gap-3 border-b border-hairline px-4 py-3 last:border-b-0 hover:bg-subtle"
                >
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-medium text-ink">{{ $listing->title }}</span>
                        <span class="mt-0.5 block text-xs text-muted">
                            <x-job.facts :listing="$listing" />
                            <span class="opacity-40">·</span>
                            {{ $listing->location ?: '—' }}
                        </span>
                    </span>
                    <span class="shrink-0 font-mono text-[11px] text-muted">{{ __(':hired of :places hired', ['hired' => $listing->hiredCount(), 'places' => $listing->positions_to_fill]) }}</span>
                </a>
            @empty
                <p class="px-4 py-8 text-center text-sm text-muted">{{ __('No vacancies from this employer for your institution.') }}</p>
            @endforelse
        </div>
    </section>
</div>
