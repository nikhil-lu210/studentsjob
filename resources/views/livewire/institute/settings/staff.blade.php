<div class="mx-auto max-w-3xl space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Staff users') }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('Career Office accounts linked to this institution.') }}</p>
    </div>

    <x-ui.card class="space-y-4">
        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Add staff user') }}</p>
        <div class="space-y-3">
            <x-form.field>
                <x-form.label required>{{ __('Full name') }}</x-form.label>
                <x-form.input wire:model="inviteName" />
                <x-form.error name="inviteName" />
            </x-form.field>
            <x-form.field>
                <x-form.label required>{{ __('Email') }}</x-form.label>
                <x-form.input type="email" wire:model="inviteEmail" />
                <x-form.error name="inviteEmail" />
            </x-form.field>
            <x-form.field>
                <x-form.label>{{ __('Password (new users only)') }}</x-form.label>
                <x-form.input type="password" wire:model="invitePassword" />
                <x-form.error name="invitePassword" />
            </x-form.field>
        </div>
        <button
            type="button"
            wire:click="addStaff"
            class="inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper shadow-soft transition-opacity hover:opacity-90"
        >
            {{ __('Add staff user') }}
        </button>
    </x-ui.card>

    <x-ui.data-table
        :paginator="$staff"
        :search-placeholder="__('Name or email')"
        :empty-title="__('No staff users yet')"
        :empty-description="__('Add a Career Office account using the form above.')"
        :show-per-page="false"
    >
        <x-slot:head>
            <x-ui.data-table-th width="34%">{{ __('Name') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="40%">{{ __('Email') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Role') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="10%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($staff as $member)
                <tr class="transition-colors hover:bg-subtle/80" wire:key="staff-{{ $member->id }}">
                    <x-ui.data-table-td>
                        <p class="font-medium text-ink">{{ $member->name }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>{{ $member->email }}</x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge tone="subtle">{{ __('Career Office') }}</x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        @if ($member->id !== auth()->id())
                            <x-ui.data-table-action
                                wire:click="removeStaff({{ $member->id }})"
                                wire:confirm="{{ __('Remove staff access for this user?') }}"
                            >{{ __('Remove') }}</x-ui.data-table-action>
                        @else
                            <span class="font-mono text-[10px] text-muted">{{ __('You') }}</span>
                        @endif
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>