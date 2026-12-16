<div class="max-w-7xl mx-auto space-y-6">
    @if ($employer === null)
        <x-ui.card class="space-y-3">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Employer profile missing') }}</h1>
            <p class="text-sm text-muted">{{ __('Contact support — your account has the employer role but no company profile.') }}</p>
        </x-ui.card>
    @elseif ($employer->isPending())
        <x-ui.card class="space-y-4">
            <div class="inline-flex items-center gap-2 font-mono text-[11px] text-muted">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                <span>{{ __('PENDING CAREER OFFICE APPROVAL') }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-ink">{{ $employer->company_name }}</h1>
            <p class="text-sm text-muted max-w-2xl leading-relaxed">
                {{ __('Your email is verified. The Career Office still needs to approve your company before you can post jobs. You will see the status change here once they decide.') }}
            </p>
            <p class="font-mono text-xs text-muted">{{ __('Registration ID:') }} {{ $employer->registration_id }}</p>
        </x-ui.card>
    @elseif ($employer->isRejected())
        <x-ui.card class="space-y-4 border-amber-200 bg-amber-50/80">
            <div class="inline-flex items-center gap-2 font-mono text-[11px] text-amber-900">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-700"></span>
                <span>{{ __('EMPLOYER APPLICATION REJECTED') }}</span>
            </div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $employer->company_name }}</h1>
            <p class="text-sm text-amber-950 leading-relaxed">{{ $employer->rejection_reason }}</p>
            <p class="text-xs text-amber-900/80 leading-relaxed">
                {{ __('You cannot post jobs while rejected. Contact the Career Office if you need to appeal. Do not register again with the same email — that account already exists; sign in instead.') }}
            </p>
        </x-ui.card>
    @elseif ($employer->isSuspended())
        <x-ui.card class="space-y-4 border-amber-200 bg-amber-50/80">
            <div class="inline-flex items-center gap-2 font-mono text-[11px] text-amber-900">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-700"></span>
                <span>{{ __('EMPLOYER ACCOUNT SUSPENDED') }}</span>
            </div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $employer->company_name }}</h1>
            <p class="text-sm text-amber-950 leading-relaxed">{{ $employer->rejection_reason }}</p>
            <p class="text-xs text-amber-900/80 leading-relaxed">
                {{ __('Your live listings were unpublished. You cannot post or republish while suspended. A Super Admin has to reinstate the account.') }}
            </p>
        </x-ui.card>
    @else
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
            <div class="min-w-0">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $employer->company_name }}</h1>
                <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Vacancies, applications, and campus partnerships for your company.') }}</p>
            </div>
            <a href="{{ route('employer.jobs.create') }}" wire:navigate class="inline-flex h-10 shrink-0 items-center rounded-xl bg-ink px-4 font-mono text-[11px] text-paper">{{ __('Post a job') }}</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('employer.jobs', ['filter' => 'all']) }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Vacancies') }}</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $listings->count() }}</p>
                <p class="mt-1 font-mono text-[11px] text-muted">{{ __(':count active', ['count' => $publishedCount]) }}</p>
            </a>
            <a href="{{ route('employer.applications') }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Applications') }}</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $applicationStats['applied'] }}</p>
                <p class="mt-1 font-mono text-[11px] text-muted">{{ __(':count still open', ['count' => $openApplicationCount]) }}</p>
            </a>
            <a href="{{ route('employer.applications', ['filter' => 'accepted']) }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Hired') }}</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $hiredCount }}</p>
                <p class="mt-1 font-mono text-[11px] text-muted">{{ __('Accepted offers') }}</p>
            </a>
            <a href="{{ route('employer.institutes') }}" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Campuses') }}</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $acceptedCampusCount }}</p>
                <p class="mt-1 font-mono text-[11px] text-muted">{{ __(':count waiting', ['count' => $pendingCollaborationCount]) }}</p>
            </a>
        </div>

        <x-ui.card class="space-y-4">
            <div>
                <h2 class="text-sm font-semibold text-ink">{{ __('Applications') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __(':count received for your jobs. The boxes are the current outcome of each one.', ['count' => $applicationStats['applied']]) }}</p>
            </div>
            <div class="grid gap-3" style="grid-template-columns: repeat(auto-fit, minmax(9rem, 1fr));">
                @foreach ($applicationStats['outcomes'] as $item)
                    <a href="{{ route('employer.applications', ['filter' => $item['key']]) }}" wire:navigate class="rounded-xl border border-hairline px-3 py-3 hover:border-ink">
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
            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Vacancies') }}</h2>
                <div class="mt-4 space-y-3">
                    @foreach ($jobCounts as $item)
                        @php $width = $listings->count() > 0 ? round($item['value'] / $listings->count() * 100) : 0; @endphp
                        <a href="{{ $item['url'] }}" wire:navigate class="block rounded-xl border border-transparent px-1 py-1 hover:border-hairline">
                            <span class="flex items-center justify-between gap-3 text-sm">
                                <span class="text-ink">{{ $item['label'] }}</span>
                                <span class="font-mono text-muted">{{ $item['value'] }}</span>
                            </span>
                            <span class="mt-1 block h-2 overflow-hidden rounded-full bg-subtle">
                                <span class="block h-full rounded-full bg-ink" style="width: {{ $width }}%"></span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </x-ui.card>
            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink">{{ __('Campuses') }}</h2>
                <div class="mt-4 space-y-3">
                    @foreach ($campusCounts as $item)
                        @php $total = collect($campusCounts)->sum('value'); $width = $total > 0 ? round($item['value'] / $total * 100) : 0; @endphp
                        <a href="{{ route('employer.institutes') }}" wire:navigate class="block rounded-xl border border-transparent px-1 py-1 hover:border-hairline">
                            <span class="flex items-center justify-between gap-3 text-sm">
                                <span class="text-ink">{{ $item['label'] }}</span>
                                <span class="font-mono text-muted">{{ $item['value'] }}</span>
                            </span>
                            <span class="mt-1 block h-2 overflow-hidden rounded-full bg-subtle">
                                <span class="block h-full rounded-full bg-ink" style="width: {{ $width }}%"></span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </x-ui.card>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <x-ui.card>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold text-ink">{{ __('Recent applications') }}</h2>
                    <a href="{{ route('employer.applications') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('See all') }}</a>
                </div>
                @if ($recentApplications === [])
                    <p class="mt-3 text-sm text-muted">{{ __('No applications yet.') }}</p>
                @else
                    <ul class="mt-4 divide-y divide-hairline">
                        @foreach ($recentApplications as $application)
                            <li class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-ink">{{ $application['student'] }}</p>
                                    <p class="mt-0.5 truncate text-xs text-muted">{{ $application['job'] }}</p>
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
            <x-ui.card>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold text-ink">{{ __('Your listings') }}</h2>
                    <a href="{{ route('employer.jobs') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('Manage all') }}</a>
                </div>
                @if ($listings->isEmpty())
                    <p class="mt-3 text-sm text-muted">{{ __('No jobs yet. Drafts stay private until you publish.') }}</p>
                @else
                    <ul class="mt-4 divide-y divide-hairline">
                        @foreach ($listings->take(5) as $listing)
                            <li class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-ink">{{ $listing->title }}</p>
                                    <p class="mt-0.5 truncate text-xs text-muted">{{ $listing->lifecycle_status->label() }} · {{ $listing->location }}</p>
                                </div>
                                <a href="{{ route('employer.jobs.edit', app(\App\Support\Jobs\JobIdEncoder::class)->encode($listing->id)) }}" wire:navigate class="shrink-0 font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2">{{ __('Edit') }}</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-ui.card>
        </div>
    @endif
</div>
