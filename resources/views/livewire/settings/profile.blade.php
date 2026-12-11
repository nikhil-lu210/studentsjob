<div class="w-full space-y-5">
    <h2 class="sr-only">{{ __('Profile settings') }}</h2>

    <x-settings.layout
        active="profile"
        :heading="__('Profile')"
        :subheading="__('Update your name and email address.')"
    >
        <form wire:submit="updateProfileInformation" class="space-y-5">
            <x-form.field>
                <x-form.label required>{{ __('Name') }}</x-form.label>
                <x-form.input wire:model="name" type="text" required autofocus autocomplete="name" />
                <x-form.error name="name" />
            </x-form.field>

            <x-form.field>
                <x-form.label required>{{ __('Email') }}</x-form.label>
                <x-form.input wire:model="email" type="email" required autocomplete="email" />
                <x-form.error name="email" />

                @if ($this->hasUnverifiedEmail)
                    <p class="mt-2 text-sm text-muted">
                        {{ __('Your email address is unverified.') }}
                        <button
                            type="button"
                            wire:click.prevent="resendVerificationNotification"
                            class="font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink"
                        >
                            {{ __('Re-send verification email') }}
                        </button>
                    </p>
                @endif
            </x-form.field>

            <div class="flex items-center gap-3 border-t border-hairline pt-5">
                <x-form.button type="submit" variant="primary">
                    {{ __('Save changes') }}
                </x-form.button>
            </div>
        </form>
    </x-settings.layout>

    @if ($this->showDeleteUser)
        <section class="mx-auto w-full max-w-5xl overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card">
            <div class="px-5 py-5 sm:px-6 sm:py-6">
                <div class="mx-auto w-full max-w-lg">
                    <livewire:settings.delete-user-form />
                </div>
            </div>
        </section>
    @endif
</div>
