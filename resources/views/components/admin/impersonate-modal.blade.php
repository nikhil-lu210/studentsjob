@props(['user'])

<x-portal.modal wire:model="impersonateOpen" :title="__('Login as :name', ['name' => $user->name])" maxWidth="max-w-md">
    <p class="text-sm leading-relaxed text-ink">{{ __('Are you sure you want to log in as :name?', ['name' => $user->name]) }}</p>
    <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('You will use this account until you log out and return to Super Admin.') }}</p>
    <x-slot:footer>
        <div class="flex flex-wrap justify-end gap-2">
            <button type="button" wire:click="$set('impersonateOpen', false)" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">{{ __('Cancel') }}</button>
            <form method="POST" action="{{ route('admin.impersonate', $user) }}">
                @csrf
                <button type="submit" class="rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper">{{ __('Yes') }}</button>
            </form>
        </div>
    </x-slot:footer>
</x-portal.modal>
