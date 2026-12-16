@props([
    'selected',
    'brief' => null,
    'officeCanAct' => false,
    'rejectTemplate' => 'role_filled',
    'offerStartsOn' => '',
    'rejectTemplates' => [],
])

@php
    $profile = $selected->studentProfile;
    $listing = $selected->jobListing;
    $rejectOptions = collect($rejectTemplates)->map(fn ($label, $key) => ['value' => $key, 'label' => $label])->values()->all();
@endphp

<div class="space-y-5">
    <div>
        @if ($profile)
            <x-ui.entity-link :href="route('institute.students.show', $profile)" class="text-lg font-semibold">{{ $profile->user?->name ?? '—' }}</x-ui.entity-link>
        @else
            <p class="text-lg font-semibold text-ink">—</p>
        @endif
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
        @if ($listing)
            <x-ui.entity-link :href="route('institute.vacancies.show', app(\App\Support\Jobs\JobIdEncoder::class)->encode($listing->id))" class="mt-1 text-sm font-medium">{{ $listing->title }}</x-ui.entity-link>
        @else
            <p class="mt-1 text-sm font-medium text-ink">—</p>
        @endif
        <p class="text-xs text-muted">
            @if ($listing?->employer)
                <x-ui.entity-link :href="route('institute.employers.show', $listing->employer)" class="text-xs text-muted">{{ $listing->company_name }}</x-ui.entity-link>
            @else
                {{ $listing?->company_name }}
            @endif
            · <x-job.facts :listing="$listing" class="text-xs text-muted" />
        </p>
    </div>

    <div>
        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Note') }}</p>
        <p class="mt-1 text-sm text-ink">{{ filled($selected->note) ? $selected->note : __('No note added.') }}</p>
    </div>

    @if ($brief)
        <x-application.decision-brief :brief="$brief" />
        @if ($profile)
            <a href="{{ route('institute.students.show', $profile) }}" wire:navigate class="inline-flex font-mono text-[11px] text-ink underline underline-offset-4">
                {{ __('Open the full student record') }}
            </a>
        @endif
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
    @elseif ($officeCanAct && $selected->status === \App\Enums\ApplicationStatus::Accepted)
        <div class="space-y-2 border-t border-hairline pt-4">
            <p class="text-sm text-ink">{{ __('This person is hired. Rejecting them opens one place. Students can apply again while this role stays published.') }}</p>
            <x-form.label>{{ __('Reject reason') }}</x-form.label>
            <x-form.nice-select model="rejectTemplate" :value="$rejectTemplate" :options="$rejectOptions" />
            <x-form.textarea wire:model="rejectNote" rows="2" placeholder="{{ __('Optional note') }}" />
            <button type="button" wire:click="reject({{ $selected->id }})" class="w-full rounded-lg border border-hairline px-4 py-2.5 font-mono text-xs">
                {{ __('Reject hire') }}
            </button>
        </div>
    @elseif (! $officeCanAct)
        <p class="rounded-lg border border-hairline bg-subtle px-3 py-2 text-sm text-muted">{{ __('The employer reviews this application. Your office can see the record, and the hiring actions stay with them.') }}</p>
    @endif
</div>
