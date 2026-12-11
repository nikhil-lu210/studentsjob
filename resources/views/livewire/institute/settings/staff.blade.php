<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold">{{ __('Staff users') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Career Office accounts linked to this institution.') }}</p>
    </div>
    <x-ui.card class="space-y-2">
        <input wire:model="inviteName" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="{{ __('Full name') }}" />
        <input wire:model="inviteEmail" type="email" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="{{ __('Email') }}" />
        <input wire:model="invitePassword" type="password" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="{{ __('Password (new users only)') }}" />
        <button type="button" wire:click="addStaff" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Add staff user') }}</button>
    </x-ui.card>
    <ul class="space-y-2">
        @foreach ($staff as $member)
            <x-ui.card class="flex justify-between items-center text-sm">
                <span>{{ $member->name }} · {{ $member->email }}</span>
                @if ($member->id !== auth()->id())
                    <button type="button" wire:click="removeStaff({{ $member->id }})" class="text-xs font-mono underline">{{ __('Remove') }}</button>
                @endif
            </x-ui.card>
        @endforeach
    </ul>
</div>