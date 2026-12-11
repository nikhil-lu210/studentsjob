<div class="max-w-7xl mx-auto space-y-6">
    @if ($pendingActivation)
        <x-ui.card class="space-y-3 border-amber-200 bg-amber-50/80">
            <div class="inline-flex items-center gap-2 font-mono text-[11px] text-amber-900">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-700"></span>
                <span>{{ __('WAITING FOR SUPER ADMIN ACTIVATION') }}</span>
            </div>
            <h2 class="text-xl font-semibold tracking-tight text-ink">{{ $institution?->name ?? __('Your institution') }}</h2>
            <p class="text-sm text-amber-950 max-w-2xl leading-relaxed">
                {{ __('Your institution is registered. A Super Admin still needs to activate it. Students cannot sign up with your email domain until then.') }}
            </p>
        </x-ui.card>
    @endif

    <div class="space-y-1.5">
        <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-ink">{{ __('Dashboard') }}</h1>
        <p class="text-sm text-muted max-w-2xl">{{ __('Your Career Office command center — jump into pending approvals and student services.') }}</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <a href="{{ route('institute.approvals.students') }}" wire:navigate>
            <x-ui.stat :label="__('Pending student documents')" :value="(string) $counts['students']" :hint="__('Approve identity before applying')" />
        </a>
        <a href="{{ route('institute.approvals.employers') }}" wire:navigate>
            <x-ui.stat :label="__('Employer collaborations')" :value="(string) $counts['employers']" :hint="__('Pending partnership requests')" />
        </a>
        <a href="{{ route('institute.approvals.internships') }}" wire:navigate>
            <x-ui.stat :label="__('Internship confirmations')" :value="(string) $counts['internships']" :hint="__('Matches awaiting your sign-off')" />
        </a>
        <a href="{{ route('institute.approvals.reported') }}" wire:navigate>
            <x-ui.stat :label="__('Reported listings')" :value="(string) $counts['reported']" :hint="__('Student-flagged jobs from partners')" />
        </a>
    </div>
</div>