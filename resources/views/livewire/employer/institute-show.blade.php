<div class="mx-auto w-full max-w-3xl space-y-5">
    <div class="min-w-0">
        <a href="{{ route('employer.candidates') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('Candidates') }}</a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $institution->name }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('The career office that verified students from this institution.') }}</p>
    </div>

    <x-ui.card>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between gap-3">
                <dt class="text-muted">{{ __('Domain') }}</dt>
                <dd class="text-ink">{{ $institution->domain ?: '—' }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-muted">{{ __('Career office') }}</dt>
                <dd class="text-ink">{{ $institution->support_email ?: '—' }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-muted">{{ __('Partnership') }}</dt>
                <dd class="text-ink">{{ $partnershipLabel ?? __('No partnership on file') }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-muted">{{ __('Your applicants') }}</dt>
                <dd class="text-ink">{{ $applicants }}</dd>
            </div>
        </dl>
    </x-ui.card>
</div>
