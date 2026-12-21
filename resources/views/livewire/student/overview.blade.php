@php
    use App\Enums\DocumentsStatus;

    $documentsApproved = ($studentProfile?->documents_status ?? null) === DocumentsStatus::Approved;
    $userName = auth()->user()?->name ?? __('Student');
@endphp

<div class="mx-auto w-full max-w-7xl space-y-5">
    <x-student.documents-apply-gate :profile="$studentProfile" />

    @if (($studentProfile?->documents_status ?? null) === DocumentsStatus::Rejected && filled($studentProfile?->documents_rejection_reason))
        <x-ui.card class="border-amber-200 bg-amber-50/80">
            <p class="font-mono text-[11px] uppercase tracking-wider text-amber-900">{{ __('Identity documents rejected') }}</p>
            <p class="mt-2 text-sm leading-relaxed text-amber-950">{{ $studentProfile->documents_rejection_reason }}</p>
            <p class="mt-2 text-xs text-amber-900/80">{{ __('Update your passport or residence documents and resubmit for review.') }}</p>
        </x-ui.card>
    @endif

    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Welcome back, :name', ['name' => $userName]) }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">
                @if ($documentsApproved)
                    {{ $campusName
                        ? __('Your documents are approved at :campus. You can apply to roles that fit your hours.', ['campus' => $campusName])
                        : __('Your documents are approved. You can apply to roles that fit your hours.') }}
                @else
                    {{ __('You can browse roles. New applications stay locked until your documents are approved.') }}
                @endif
            </p>
        </div>
        <a href="{{ route('student.jobs') }}" wire:navigate class="inline-flex h-10 shrink-0 items-center rounded-xl bg-ink px-4 font-mono text-[11px] text-paper">{{ __('Browse jobs') }}</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('student.jobs') }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Open roles') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $eligibleCount }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Within your hours and campus') }}</p>
        </a>
        <a href="{{ route('student.applications') }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Applications') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $applicationStats['applied'] }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __(':count still open', ['count' => $activeApplicationCount]) }}</p>
        </a>
        <a href="{{ route('student.offers') }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Open offers') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $openOfferCount }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Waiting for your answer') }}</p>
        </a>
        <a href="{{ route('student.credentials') }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Work cap') }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $hoursLabel }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted">{{ $hoursHint }}</p>
        </a>
    </div>

    <x-ui.card class="space-y-4">
        <div>
            <h2 class="text-sm font-semibold text-ink">{{ __('Applications') }}</h2>
            <p class="mt-1 text-sm text-muted">{{ __(':count sent. The boxes are where each one stands now.', ['count' => $applicationStats['applied']]) }}</p>
        </div>
        <div class="grid gap-3" style="grid-template-columns: repeat(auto-fit, minmax(9rem, 1fr));">
            @foreach ($applicationStats['outcomes'] as $item)
                <a href="{{ route('student.applications', ['filter' => $item['key']]) }}" wire:navigate class="rounded-xl border border-hairline px-3 py-3 hover:border-ink">
                    <p class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-wider text-muted">
                        <span class="inline-block h-2 w-2 rounded-full" style="background: {{ $item['color'] }}"></span>
                        {{ $item['label'] }}
                    </p>
                    <p class="mt-1 text-xl font-semibold text-ink">{{ $item['value'] }}</p>
                </a>
            @endforeach
        </div>
        @include('livewire.admin.partials.institution-student-stats', ['stats' => $applicationStats, 'section' => 'chart'])
    </x-ui.card>

    <div class="grid gap-4 lg:grid-cols-2">
        <div class="space-y-3">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-ink">{{ __('Recommended roles') }}</h2>
                <a href="{{ route('student.recommendations') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('See recommendations') }}</a>
            </div>
            @forelse ($jobs as $job)
                <a
                    href="{{ route('student.jobs.show', ['hash' => $job->hash]) }}"
                    wire:navigate
                    class="block rounded-2xl border border-hairline bg-paper p-5 shadow-soft hover:border-ink"
                    data-test="overview-job-{{ $job->id }}"
                >
                    <p class="font-mono text-[11px] text-muted">{{ __(':hours hrs/wk', ['hours' => $job->scheduled_hours_per_week]) }}</p>
                    <h3 class="mt-1 text-base font-semibold text-ink">{{ $job->title }}</h3>
                    <p class="mt-0.5 text-xs text-muted">{{ $job->company_name }} · {{ $job->location }}</p>
                    @if (filled($job->recommendation_reason ?? null))
                        <p class="mt-1 text-xs text-muted">{{ $job->recommendation_reason }}</p>
                    @endif
                </a>
            @empty
                <x-ui.card class="space-y-3 text-center">
                    <p class="font-mono text-xs text-muted">{{ __('No recommended jobs right now.') }}</p>
                    <a href="{{ route('student.jobs') }}" wire:navigate class="inline-block font-mono text-xs text-ink underline underline-offset-4">{{ __('Browse all jobs') }}</a>
                </x-ui.card>
            @endforelse
        </div>

        <x-ui.card>
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-ink">{{ __('Recent applications') }}</h2>
                <a href="{{ route('student.applications') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('See all') }}</a>
            </div>
            @if ($recentApplications === [])
                <p class="mt-3 text-sm text-muted">{{ __('You have not applied yet.') }}</p>
            @else
                <ul class="mt-4 divide-y divide-hairline">
                    @foreach ($recentApplications as $application)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <a href="{{ $application['url'] }}" wire:navigate class="block truncate text-sm font-medium text-ink hover:underline">{{ $application['title'] }}</a>
                                <p class="mt-0.5 truncate text-xs text-muted">{{ $application['company'] }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-xs font-medium text-ink">{{ $application['status'] }}</p>
                                <p class="mt-0.5 font-mono text-[10px] text-muted">{{ $application['updated'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-ui.card>
    </div>
</div>
