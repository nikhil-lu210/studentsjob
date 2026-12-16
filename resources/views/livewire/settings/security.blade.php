<div class="w-full">
    <h2 class="sr-only">{{ __('Security settings') }}</h2>

    <x-settings.layout
        active="security"
        :heading="__('Update password')"
        :subheading="__('Use a long, unique password to keep your account secure.')"
    >
        <form wire:submit="updatePassword" class="space-y-5">
            <x-form.field>
                <x-form.label required>{{ __('Current password') }}</x-form.label>
                <x-form.input
                    wire:model="current_password"
                    type="password"
                    required
                    autocomplete="current-password"
                />
                <x-form.error name="current_password" />
            </x-form.field>

            <x-form.field>
                <x-form.label required>{{ __('New password') }}</x-form.label>
                <x-form.input
                    wire:model="password"
                    type="password"
                    required
                    autocomplete="new-password"
                />
                <x-form.error name="password" />
            </x-form.field>

            <x-form.field>
                <x-form.label required>{{ __('Confirm password') }}</x-form.label>
                <x-form.input
                    wire:model="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                />
                <x-form.error name="password_confirmation" />
            </x-form.field>

            <div class="flex items-center gap-3 border-t border-hairline pt-5">
                <x-form.button type="submit" variant="primary" data-test="update-password-button">
                    {{ __('Save password') }}
                </x-form.button>
            </div>
        </form>

        @if ($canManageTwoFactor)
            <section class="mt-10 space-y-4 border-t border-hairline pt-8">
                <div>
                    <h3 class="text-sm font-semibold text-ink">{{ __('Two-factor authentication') }}</h3>
                    <p class="mt-1 text-sm text-muted">
                        {{ __('Add a second step at sign-in using an authenticator app.') }}
                    </p>
                </div>

                <div class="space-y-4" wire:cloak>
                    @if ($twoFactorEnabled)
                        <p class="text-sm text-muted">
                            {{ __('You will be prompted for a secure, random pin during login, which you can retrieve from the TOTP-supported application on your phone.') }}
                        </p>
                        <x-form.button type="button" variant="secondary" wire:click="disable">
                            {{ __('Disable 2FA') }}
                        </x-form.button>
                        <livewire:settings.two-factor.recovery-codes :$requiresConfirmation />
                    @else
                        <p class="text-sm text-muted">
                            {{ __('When you enable two-factor authentication, you will be prompted for a secure pin during login. This pin can be retrieved from a TOTP-supported application on your phone.') }}
                        </p>
                        <x-form.button type="button" variant="primary" wire:click="enable">
                            {{ __('Enable 2FA') }}
                        </x-form.button>
                    @endif
                </div>
            </section>

            <flux:modal
                name="two-factor-setup-modal"
                class="max-w-md md:min-w-md"
                @close="closeModal"
                wire:model="showModal"
            >
                <div class="space-y-6">
                    <div class="flex flex-col items-center space-y-4">
                        <div class="rounded-full border border-hairline bg-subtle p-3">
                            <flux:icon.qr-code class="relative z-20" />
                        </div>
                        <div class="space-y-2 text-center">
                            <h3 class="text-base font-semibold text-ink">{{ $this->modalConfig['title'] }}</h3>
                            <p class="text-sm text-muted">{{ $this->modalConfig['description'] }}</p>
                        </div>
                    </div>

                    @if ($showVerificationStep)
                        <div class="space-y-6">
                            <div
                                class="flex flex-col items-center justify-center space-y-3"
                                x-data
                                x-init="$nextTick(() => $el.querySelector('input')?.focus())"
                            >
                                <flux:otp
                                    name="code"
                                    wire:model="code"
                                    length="6"
                                    label="OTP Code"
                                    label:sr-only
                                    class="mx-auto"
                                />
                            </div>

                            <div class="flex items-center gap-3">
                                <button type="button" wire:click="resetVerification" class="flex-1 rounded-lg border border-hairline px-3.5 py-2.5 font-mono text-xs hover:border-ink">
                                    {{ __('Back') }}
                                </button>
                                <button
                                    type="button"
                                    wire:click="confirmTwoFactor"
                                    x-bind:disabled="$wire.code.length < 6"
                                    class="flex-1 rounded-lg bg-ink px-3.5 py-2.5 font-mono text-xs text-paper disabled:opacity-60"
                                >
                                    {{ __('Confirm') }}
                                </button>
                            </div>
                        </div>
                    @else
                        @error('setupData')
                            <div class="rounded-xl border border-hairline bg-subtle px-3.5 py-3 text-sm text-ink">{{ $message }}</div>
                        @enderror

                        <div class="flex justify-center">
                            <div class="relative aspect-square w-64 overflow-hidden rounded-xl border border-hairline">
                                @empty($qrCodeSvg)
                                    <div class="absolute inset-0 flex animate-pulse items-center justify-center bg-subtle">
                                        <flux:icon.loading />
                                    </div>
                                @else
                                    <div x-data class="flex h-full items-center justify-center p-4">
                                        <div class="rounded bg-paper p-3">
                                            {!! $qrCodeSvg !!}
                                        </div>
                                    </div>
                                @endempty
                            </div>
                        </div>

                        <button
                            type="button"
                            :disabled="$errors->has('setupData')"
                            wire:click="showVerificationIfNecessary"
                            class="w-full rounded-lg bg-ink px-3.5 py-2.5 font-mono text-xs text-paper disabled:opacity-60"
                        >
                            {{ $this->modalConfig['buttonText'] }}
                        </button>

                        <div class="space-y-4">
                            <div class="relative flex w-full items-center justify-center">
                                <div class="absolute inset-0 top-1/2 h-px w-full bg-hairline"></div>
                                <span class="relative bg-paper px-2 text-xs text-muted">
                                    {{ __('or, enter the code manually') }}
                                </span>
                            </div>

                            <div
                                class="flex items-center gap-2"
                                x-data="{
                                    copied: false,
                                    async copy() {
                                        try {
                                            await navigator.clipboard.writeText('{{ $manualSetupKey }}');
                                            this.copied = true;
                                            setTimeout(() => this.copied = false, 1500);
                                        } catch (e) {
                                            console.warn('Could not copy to clipboard');
                                        }
                                    }
                                }"
                            >
                                <div class="flex w-full items-stretch overflow-hidden rounded-xl border border-hairline">
                                    @empty($manualSetupKey)
                                        <div class="flex w-full items-center justify-center bg-subtle p-3">
                                            <flux:icon.loading variant="mini" />
                                        </div>
                                    @else
                                        <input
                                            type="text"
                                            readonly
                                            value="{{ $manualSetupKey }}"
                                            class="w-full bg-transparent p-3 font-mono text-xs text-ink outline-none"
                                        />
                                        <button
                                            type="button"
                                            @click="copy()"
                                            class="border-l border-hairline px-3 text-muted hover:text-ink"
                                        >
                                            <span x-show="!copied">{{ __('Copy') }}</span>
                                            <span x-show="copied" x-cloak>{{ __('Copied') }}</span>
                                        </button>
                                    @endempty
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </flux:modal>
        @endif

        @if ($canManagePasskeys)
            <section class="mt-10 space-y-4 border-t border-hairline pt-8">
                <div>
                    <h3 class="text-sm font-semibold text-ink">{{ __('Passkeys') }}</h3>
                    <p class="mt-1 text-sm text-muted">
                        {{ __('Manage your passkeys for passwordless sign-in.') }}
                    </p>
                </div>

                <div class="space-y-4" wire:cloak>
                    <div class="overflow-hidden rounded-xl border border-hairline">
                        @forelse ($passkeys as $passkey)
                            <div @class([
                                'flex items-center justify-between gap-3 p-4',
                                'border-b border-hairline' => ! $loop->last,
                            ])>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-ink">{{ $passkey['name'] }}</p>
                                    <p class="mt-0.5 font-mono text-[11px] text-muted">
                                        {{ __('Added :time', ['time' => $passkey['created_at_diff']]) }}
                                        @if ($passkey['last_used_at_diff'])
                                            · {{ __('Last used :time', ['time' => $passkey['last_used_at_diff']]) }}
                                        @endif
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    wire:click="confirmDelete({{ $passkey['id'] }})"
                                    class="shrink-0 rounded-lg border border-hairline px-2.5 py-1.5 font-mono text-[11px] hover:border-ink"
                                >
                                    {{ __('Remove') }}
                                </button>
                            </div>
                        @empty
                            <div class="px-4 py-8 text-center">
                                <p class="text-sm font-medium text-ink">{{ __('No passkeys yet') }}</p>
                                <p class="mt-1 text-sm text-muted">{{ __('Add a passkey to sign in without a password') }}</p>
                            </div>
                        @endforelse
                    </div>

                    <x-passkey-registration />
                </div>
            </section>
        @endif
    </x-settings.layout>

    <flux:modal
        name="delete-passkey-modal"
        class="max-w-md md:min-w-md"
        @close="closeDeleteModal"
        wire:model="showDeleteModal"
    >
        <div class="space-y-6">
            <div class="space-y-2">
                <h3 class="text-base font-semibold text-ink">{{ __('Remove passkey') }}</h3>
                <p class="text-sm text-muted">
                    {{ __('Are you sure you want to remove the passkey ":name"? You will no longer be able to use it to sign in.', ['name' => $deletingPasskeyName]) }}
                </p>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" wire:click="closeDeleteModal" class="rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] hover:border-ink">
                    {{ __('Cancel') }}
                </button>
                <button type="button" wire:click="deletePasskey" class="rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper hover:opacity-90">
                    {{ __('Remove passkey') }}
                </button>
            </div>
        </div>
    </flux:modal>
</div>
