<div class="max-w-xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold">{{ __('Institution profile') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Public-facing name and Career Office contact details.') }}</p>
    </div>
    <x-ui.card class="space-y-3">
        <input wire:model="name" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="{{ __('Institution name') }}" />
        <input wire:model="supportEmail" type="email" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="{{ __('Support email') }}" />
        <input wire:model="supportLabel" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="{{ __('Support label') }}" />
        <button type="button" wire:click="save" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Save profile') }}</button>
    </x-ui.card>
</div>