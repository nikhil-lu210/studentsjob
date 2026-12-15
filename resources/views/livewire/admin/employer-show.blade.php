<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ route('admin.employers') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('← All employers') }}</a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $employer->company_name }}</h1>
                <x-ui.badge :tone="$employer->isApproved() ? 'ink' : 'subtle'">{{ $employer->approval_status->label() }}</x-ui.badge>
                @if ($employer->user?->banned_at)
                    <x-ui.badge tone="subtle">{{ __('Banned') }}</x-ui.badge>
                @endif
            </div>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ $employer->user?->email ?: __('No login') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if ($employer->user && $employer->user->banned_at === null && ! $employer->user->hasRole(\App\Enums\Role::Superadmin->value))
                <button type="button" wire:click="$set('impersonateOpen', true)" class="inline-flex h-9 items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 text-sm font-medium text-ink hover:border-ink">{{ __('Login as :name', ['name' => $employer->user->name]) }}</button>
            @endif
            <button type="button" wire:click="openEdit" class="inline-flex items-center rounded-lg border border-hairline bg-paper px-3 py-2 font-mono text-[11px] text-ink hover:border-ink">{{ __('Edit') }}</button>
            <button type="button" wire:click="openAddInstitute" class="inline-flex items-center rounded-lg border border-hairline bg-paper px-3 py-2 font-mono text-[11px] text-ink hover:border-ink">{{ __('Add institute') }}</button>
            @unless ($employer->isApproved())
                <button type="button" wire:click="approve" class="inline-flex items-center rounded-lg border border-ink bg-ink px-3 py-2 font-mono text-[11px] text-paper">{{ __('Approve') }}</button>
            @endunless
            @unless ($employer->isRejected())
                <button type="button" wire:click="openDecision('reject')" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Reject') }}</button>
            @endunless
            @if ($employer->isApproved())
                <button type="button" wire:click="openDecision('suspend')" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Suspend') }}</button>
            @endif
            @if ($employer->user)
                @if ($employer->user->banned_at)
                    <button type="button" wire:click="unbanAccount" class="inline-flex items-center rounded-lg border border-hairline bg-paper px-3 py-2 font-mono text-[11px] text-ink hover:border-ink">{{ __('Unban') }}</button>
                @else
                    <button type="button" wire:click="openBan" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Ban') }}</button>
                @endif
            @endif
        </div>
    </div>

    <div class="flex flex-wrap gap-1 border-b border-hairline">
        @foreach ([
            'overview' => __('Overview'),
            'institutes' => __('Institutes'),
            'openings' => __('Openings'),
            'applications' => __('Applications'),
        ] as $key => $label)
            <button
                type="button"
                wire:click="showTab('{{ $key }}')"
                @class([
                    '-mb-px border-b-2 px-3 py-2 text-sm transition-colors',
                    'border-ink font-medium text-ink' => $tab === $key,
                    'border-transparent text-muted hover:text-ink' => $tab !== $key,
                ])
            >{{ $label }}</button>
        @endforeach
    </div>

    @if ($tab === 'overview')
        @include('livewire.admin.partials.employer-overview')
    @elseif ($tab === 'institutes')
        @include('livewire.admin.partials.employer-institutes')
    @elseif ($tab === 'openings')
        @include('livewire.admin.partials.employer-openings')
    @elseif ($tab === 'applications')
        @include('livewire.admin.partials.employer-applications')
    @endif

    @include('livewire.admin.partials.application-stats-modals')

    @if ($employer->user)
        <x-admin.impersonate-modal :user="$employer->user" />
    @endif

    <x-portal.modal wire:model="editOpen" :title="__('Edit employer')" maxWidth="max-w-lg">
        <form wire:submit="saveEmployer" class="space-y-4">
            <div>
                <x-form.label for="employer-name">{{ __('Company') }}</x-form.label>
                <x-form.input id="employer-name" wire:model="editName" class="mt-1" />
                @error('editName') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="employer-registration">{{ __('Registration ID') }}</x-form.label>
                <x-form.input id="employer-registration" wire:model="editRegistration" class="mt-1" />
                @error('editRegistration') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="employer-phone">{{ __('Phone') }}</x-form.label>
                <x-form.input id="employer-phone" wire:model="editPhone" class="mt-1" />
                @error('editPhone') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="inline-flex items-center rounded-lg border border-ink bg-ink px-3 py-2 font-mono text-[11px] text-paper">{{ __('Save') }}</button>
        </form>
    </x-portal.modal>

    <x-portal.modal wire:model="addInstituteOpen" :title="__('Add institute')" maxWidth="max-w-xl">
        <div class="space-y-4">
            <p class="text-sm text-muted">{{ __('Active campuses that are not already partners. Starting a collaboration tells the employer and that campus\'s students.') }}</p>
            <x-form.input wire:model.live.debounce.300ms="instituteSearch" placeholder="{{ __('Search name or domain') }}" />
            @if ($instituteChoices->isEmpty())
                <p class="text-sm text-muted">{{ __('No campuses are available to add.') }}</p>
            @else
                <ul class="divide-y divide-hairline rounded-xl border border-hairline">
                    @foreach ($instituteChoices as $choice)
                        <li class="flex items-center justify-between gap-3 px-3 py-2" wire:key="add-campus-{{ $choice->id }}">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-ink">{{ $choice->name }}</p>
                                <p class="truncate text-xs text-muted">{{ $choice->domain ?: '—' }}</p>
                            </div>
                            <button type="button" wire:click="startCollaboration({{ $choice->id }})" class="inline-flex shrink-0 items-center rounded-lg border border-hairline px-2.5 py-1.5 font-mono text-[11px] text-ink hover:border-ink">{{ __('Add') }}</button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </x-portal.modal>

    <x-portal.modal wire:model="endOpen" :title="__('Remove institute')" maxWidth="max-w-lg">
        <form wire:submit="endCollaboration" class="space-y-4">
            <p class="text-sm text-muted">{{ __('The partnership ends. This employer\'s jobs are hidden from that campus, and the employer is told.') }}</p>
            <div>
                <x-form.label for="end-campus-reason">{{ __('Reason') }}</x-form.label>
                <x-form.textarea id="end-campus-reason" wire:model="endReason" rows="4" class="mt-1" />
                @error('endReason') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('End collaboration') }}</button>
        </form>
    </x-portal.modal>

    <x-portal.modal wire:model="decisionOpen" :title="$decision === 'ban' ? __('Ban account') : ($decision === 'reject' ? __('Reject employer') : __('Suspend employer'))" maxWidth="max-w-lg">
        <form wire:submit="{{ $decision === 'ban' ? 'banAccount' : 'decide' }}" class="space-y-4">
            <p class="text-sm text-muted">
                @if ($decision === 'ban')
                    {{ __('They are signed out and cannot sign in until you restore the account. The company approval is unchanged.') }}
                @elseif ($decision === 'reject')
                    {{ __('The company is marked rejected and the account is emailed.') }}
                @else
                    {{ __('Live job posts are unpublished and the account is emailed.') }}
                @endif
            </p>
            <div>
                <x-form.label for="decision-reason">{{ __('Reason') }}</x-form.label>
                <x-form.textarea id="decision-reason" wire:model="decisionReason" rows="4" class="mt-1" />
                @error('decisionReason') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">
                {{ $decision === 'ban' ? __('Ban account') : ($decision === 'reject' ? __('Reject') : __('Suspend')) }}
            </button>
        </form>
    </x-portal.modal>
</div>
