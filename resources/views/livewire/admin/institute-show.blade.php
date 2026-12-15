<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ route('admin.institutes') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('← All institutes') }}</a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $institution->name }}</h1>
                @if ($institution->is_active)
                    <x-ui.badge tone="ink">{{ __('Active') }}</x-ui.badge>
                @else
                    <x-ui.badge tone="subtle">{{ __('Inactive') }}</x-ui.badge>
                @endif
            </div>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ $institution->support_label ?: __('Career office') }} · {{ $institution->domain ?: __('No domain') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach ($officers as $officer)
                @if ($officer->banned_at === null && ! $officer->hasRole(\App\Enums\Role::Superadmin->value))
                    <button type="button" wire:click="openImpersonate({{ $officer->id }})" class="inline-flex h-9 items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 text-sm font-medium text-ink hover:border-ink">{{ __('Login as :name', ['name' => $officer->name]) }}</button>
                @endif
            @endforeach
            <button type="button" wire:click="openEdit" class="inline-flex items-center rounded-lg border border-hairline bg-paper px-3 py-2 font-mono text-[11px] text-ink hover:border-ink">{{ __('Edit') }}</button>
            <button type="button" wire:click="openAddEmployer" class="inline-flex items-center rounded-lg border border-hairline bg-paper px-3 py-2 font-mono text-[11px] text-ink hover:border-ink">{{ __('Add employer') }}</button>
            <button
                type="button"
                wire:click="toggleActive"
                class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] {{ $institution->is_active ? 'text-white hover:opacity-90' : 'border-hairline bg-paper text-ink hover:border-ink' }}"
                @if ($institution->is_active) style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;" @endif
            >{{ $institution->is_active ? __('Deactivate') : __('Activate') }}</button>
        </div>
    </div>

    <div class="flex flex-wrap gap-1 border-b border-hairline">
        @foreach ([
            'overview' => __('Overview'),
            'students' => __('Students'),
            'employers' => __('Employers'),
            'openings' => __('Openings'),
            'academics' => __('Academics'),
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
        @include('livewire.admin.partials.institute-overview')
    @elseif ($tab === 'students')
        @include('livewire.admin.partials.institute-students')
    @elseif ($tab === 'employers')
        @include('livewire.admin.partials.institute-employers')
    @elseif ($tab === 'openings')
        @include('livewire.admin.partials.institute-openings')
    @else
        @include('livewire.admin.partials.institute-academics')
    @endif

    @include('livewire.admin.partials.application-stats-modals')

    <x-portal.modal wire:model="editOpen" :title="__('Edit institute')" maxWidth="max-w-lg">
        <form wire:submit="saveInstitution" class="space-y-4">
            <div>
                <x-form.label for="edit-name">{{ __('Name') }}</x-form.label>
                <x-form.input id="edit-name" wire:model="editName" class="mt-1" />
                @error('editName') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="edit-domain">{{ __('Domain') }}</x-form.label>
                <x-form.input id="edit-domain" wire:model="editDomain" class="mt-1" />
                @error('editDomain') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="edit-email">{{ __('Career office email') }}</x-form.label>
                <x-form.input id="edit-email" type="email" wire:model="editEmail" class="mt-1" />
                @error('editEmail') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="edit-label">{{ __('Desk name') }}</x-form.label>
                <x-form.input id="edit-label" wire:model="editLabel" class="mt-1" />
                @error('editLabel') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="inline-flex items-center rounded-lg border border-ink bg-ink px-3 py-2 font-mono text-[11px] text-paper">{{ __('Save') }}</button>
        </form>
    </x-portal.modal>

    <x-portal.modal wire:model="banOpen" :title="__('Ban student')" maxWidth="max-w-lg">
        <form wire:submit="banStudent" class="space-y-4">
            <p class="text-sm text-muted">{{ __('They are signed out and cannot sign in until you restore the account.') }}</p>
            <div>
                <x-form.label for="ban-reason">{{ __('Reason') }}</x-form.label>
                <x-form.textarea id="ban-reason" wire:model="banReason" rows="4" class="mt-1" />
                @error('banReason') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Ban student') }}</button>
        </form>
    </x-portal.modal>

    <x-portal.modal wire:model="addEmployerOpen" :title="__('Add employer')" maxWidth="max-w-xl">
        <div class="space-y-4">
            <p class="text-sm text-muted">{{ __('Approved companies that are not already partners. Starting a collaboration tells the employer and the students.') }}</p>
            <x-form.input wire:model.live.debounce.300ms="employerSearch" placeholder="{{ __('Search company or email') }}" />
            @if ($employerChoices->isEmpty())
                <p class="text-sm text-muted">{{ __('No employers are available to add.') }}</p>
            @else
                <ul class="divide-y divide-hairline rounded-xl border border-hairline">
                    @foreach ($employerChoices as $choice)
                        <li class="flex items-center justify-between gap-3 px-3 py-2" wire:key="add-employer-{{ $choice->id }}">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-ink">{{ $choice->company_name }}</p>
                                <p class="truncate text-xs text-muted">{{ $choice->user?->email ?: '—' }}</p>
                            </div>
                            <button type="button" wire:click="startCollaboration({{ $choice->id }})" class="inline-flex shrink-0 items-center rounded-lg border border-hairline px-2.5 py-1.5 font-mono text-[11px] text-ink hover:border-ink">{{ __('Add') }}</button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </x-portal.modal>

    @php
        $impersonateUser = $officers->firstWhere('id', $impersonateUserId);
    @endphp
    @if ($impersonateUser)
        <x-admin.impersonate-modal :user="$impersonateUser" />
    @endif

    <x-portal.modal wire:model="endOpen" :title="__('Remove employer')" maxWidth="max-w-lg">
        <form wire:submit="endCollaboration" class="space-y-4">
            <p class="text-sm text-muted">{{ __('The partnership ends. Their jobs are hidden from this campus, and the employer is told.') }}</p>
            <div>
                <x-form.label for="end-reason">{{ __('Reason') }}</x-form.label>
                <x-form.textarea id="end-reason" wire:model="endReason" rows="4" class="mt-1" />
                @error('endReason') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('End collaboration') }}</button>
        </form>
    </x-portal.modal>
</div>
