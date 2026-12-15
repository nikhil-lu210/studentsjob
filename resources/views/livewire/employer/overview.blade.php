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
        <x-ui.card class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 font-mono text-[11px] text-muted">
                    <span class="w-1.5 h-1.5 rounded-full bg-ink"></span>
                    <span>{{ __('APPROVED EMPLOYER') }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-ink">{{ $employer->company_name }}</h1>
                <p class="text-xs sm:text-sm text-muted max-w-2xl leading-relaxed">
                    {{ __('Post a role, preview it, then publish. Students see live listings straight away.') }}
                </p>
            </div>
            <a
                href="{{ route('employer.jobs.create') }}"
                wire:navigate
                class="px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl shadow-soft hover:bg-neutral-800 transition-all shrink-0"
            >
                {{ __('Post a job') }}
            </a>
        </x-ui.card>

        @if ($pendingCollaborationCount > 0)
            <x-ui.card class="p-4 bg-subtle border border-hairline">
                <p class="text-sm text-muted leading-relaxed">
                    {{ __(':count institute collaboration(s) pending', ['count' => $pendingCollaborationCount]) }}
                </p>
            </x-ui.card>
        @endif

        @if ($listings->isEmpty())
            <x-ui.card class="space-y-4 text-center py-12">
                <h2 class="text-lg font-semibold text-ink">{{ __('No jobs yet') }}</h2>
                <p class="text-sm text-muted">{{ __('When you are ready, post your first listing. Drafts stay private until you publish.') }}</p>
                <a
                    href="{{ route('employer.jobs.create') }}"
                    wire:navigate
                    class="inline-flex px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl shadow-soft hover:bg-neutral-800 transition-all"
                >
                    {{ __('Post a job') }}
                </a>
            </x-ui.card>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-ui.stat label="Published" :value="(string) $publishedCount" hint="Visible to students" />
                <x-ui.stat label="Drafts" :value="(string) $draftCount" hint="Not live yet" />
                <x-ui.stat label="All listings" :value="(string) $listings->count()" hint="Your company only" />
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-ink">{{ __('Your listings') }}</h2>
                    <a href="{{ route('employer.jobs') }}" wire:navigate class="font-mono text-xs underline underline-offset-4">{{ __('Manage all →') }}</a>
                </div>
                @foreach ($listings->take(5) as $listing)
                    <x-ui.card class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-ink">{{ $listing->title }}</p>
                            <p class="text-xs text-muted">
                                {{ $listing->lifecycle_status->label() }}
                                <span class="opacity-40">·</span>
                                <x-job.facts :listing="$listing" />
                                <span class="opacity-40">·</span>
                                {{ $listing->location }}
                            </p>
                        </div>
                        <a
                            href="{{ route('employer.jobs.edit', app(\App\Support\Jobs\JobIdEncoder::class)->encode($listing->id)) }}"
                            wire:navigate
                            class="font-mono text-xs underline underline-offset-4"
                        >
                            {{ __('Edit') }}
                        </a>
                    </x-ui.card>
                @endforeach
            </div>
        @endif
    @endif
</div>
