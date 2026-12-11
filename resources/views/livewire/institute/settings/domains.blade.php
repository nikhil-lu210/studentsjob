<div class="max-w-xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold">{{ __('Allowed email domains') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Students and staff must use these domains when registering.') }}</p>
    </div>
    <x-ui.card class="flex gap-2">
        <input wire:model="newDomain" class="flex-1 border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="university.ac.cy" />
        <button type="button" wire:click="addDomain" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Add') }}</button>
    </x-ui.card>
    @error('newDomain') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
    <ul class="space-y-2">
        @foreach ($domains as $domain)
            <x-ui.card class="flex items-center justify-between text-sm">
                <span class="font-mono">{{ $domain->domain }}</span>
                <div class="flex gap-2 text-xs font-mono">
                    <button type="button" wire:click="toggle({{ $domain->id }})">{{ $domain->is_active ? __('Deactivate') : __('Activate') }}</button>
                    <button type="button" wire:click="delete({{ $domain->id }})" wire:confirm="{{ __('Remove this domain?') }}">{{ __('Delete') }}</button>
                </div>
            </x-ui.card>
        @endforeach
    </ul>
</div>