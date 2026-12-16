<div class="space-y-4">
    <div>
        <h3 class="text-sm font-semibold text-ink">{{ __('Delete account') }}</h3>
        <p class="mt-1 text-sm text-muted">
            {{ __('Permanently delete your account and all associated data. This cannot be undone.') }}
        </p>
    </div>

    <x-form.button
        type="button"
        variant="secondary"
        wire:click="$set('confirmOpen', true)"
        data-test="delete-account-button"
    >
        {{ __('Delete account') }}
    </x-form.button>

    <x-portal.modal wire:model="confirmOpen" :title="__('Delete account')" maxWidth="max-w-md">
        <form wire:submit="deleteUser" class="space-y-4">
            <p class="text-sm leading-relaxed text-muted">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Enter your password to confirm.') }}
            </p>

            <x-form.field>
                <x-form.label required>{{ __('Password') }}</x-form.label>
                <x-form.input wire:model="password" type="password" autocomplete="current-password" />
                <x-form.error name="password" />
            </x-form.field>

            <div class="flex flex-wrap justify-end gap-2 pt-1">
                <x-form.button type="button" variant="secondary" wire:click="$set('confirmOpen', false)">
                    {{ __('Cancel') }}
                </x-form.button>
                <x-form.button type="submit" variant="danger" data-test="confirm-delete-user-button">
                    {{ __('Delete account') }}
                </x-form.button>
            </div>
        </form>
    </x-portal.modal>
</div>
