<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Email') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('These are the mail server settings the portal uses. Saving them overrides the values from the environment file. In-app notices still appear when email is turned off.') }}</p>
    </div>

    <form wire:submit="saveServer">
        <x-ui.card class="space-y-4">
            <h2 class="text-sm font-semibold text-ink">{{ __('Mail server') }}</h2>
            <x-form.field>
                <x-form.label required>{{ __('Mailer') }}</x-form.label>
                <x-form.nice-select
                    model="mailer"
                    :value="$mailer"
                    :options="[
                        ['value' => 'smtp', 'label' => __('SMTP')],
                        ['value' => 'log', 'label' => __('Log only')],
                        ['value' => 'sendmail', 'label' => __('Sendmail')],
                    ]"
                />
                <x-form.error name="mailer" />
            </x-form.field>
            <div class="grid gap-4 sm:grid-cols-3">
                <x-form.field class="sm:col-span-2">
                    <x-form.label>{{ __('Host') }}</x-form.label>
                    <x-form.input wire:model="host" placeholder="smtp.example.com" />
                    <x-form.error name="host" />
                </x-form.field>
                <x-form.field>
                    <x-form.label>{{ __('Port') }}</x-form.label>
                    <x-form.input wire:model="port" inputmode="numeric" placeholder="587" />
                    <x-form.error name="port" />
                </x-form.field>
            </div>
            <x-form.field>
                <x-form.label>{{ __('Encryption') }}</x-form.label>
                <x-form.nice-select
                    model="scheme"
                    :value="$scheme"
                    :options="[
                        ['value' => '', 'label' => __('None')],
                        ['value' => 'smtp', 'label' => __('TLS')],
                        ['value' => 'smtps', 'label' => __('SSL')],
                    ]"
                />
                <x-form.error name="scheme" />
            </x-form.field>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.field>
                    <x-form.label>{{ __('Username') }}</x-form.label>
                    <x-form.input wire:model="username" autocomplete="off" />
                    <x-form.error name="username" />
                </x-form.field>
                <x-form.field>
                    <x-form.label>{{ __('Password') }}</x-form.label>
                    <x-form.input type="password" wire:model="password" autocomplete="new-password" placeholder="{{ __('Leave blank to keep the current password') }}" />
                    <x-form.error name="password" />
                </x-form.field>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.field>
                    <x-form.label>{{ __('From address') }}</x-form.label>
                    <x-form.input type="email" wire:model="fromAddress" placeholder="hello@studentsjob.work" />
                    <x-form.error name="fromAddress" />
                </x-form.field>
                <x-form.field>
                    <x-form.label>{{ __('From name') }}</x-form.label>
                    <x-form.input wire:model="fromName" placeholder="StudentsJob" />
                    <x-form.error name="fromName" />
                </x-form.field>
            </div>
            <x-form.button type="submit">{{ __('Save mail server') }}</x-form.button>
        </x-ui.card>
    </form>

    <form wire:submit="saveRoles">
        <x-ui.card class="space-y-4">
            <div>
                <h2 class="text-sm font-semibold text-ink">{{ __('Who can send and receive') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('Receive off means that role is not emailed. Send off means changes made by that role do not email anyone else. Password resets and email verification still send.') }}</p>
            </div>
            <div class="overflow-hidden rounded-xl border border-hairline">
                <table class="w-full text-sm">
                    <thead class="bg-subtle text-left font-mono text-[10px] uppercase tracking-wider text-muted">
                        <tr>
                            <th class="px-4 py-3 font-medium">{{ __('Role') }}</th>
                            <th class="px-4 py-3 font-medium">{{ __('Receive') }}</th>
                            <th class="px-4 py-3 font-medium">{{ __('Send') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline">
                        @foreach ($roles as $role)
                            <tr>
                                <td class="px-4 py-3 text-ink">{{ $role['label'] }}</td>
                                <td class="px-4 py-3">
                                    <input type="checkbox" wire:model="roleMail.{{ $role['value'] }}.receive" class="rounded border-hairline text-ink focus:ring-ink/20" />
                                </td>
                                <td class="px-4 py-3">
                                    <input type="checkbox" wire:model="roleMail.{{ $role['value'] }}.send" class="rounded border-hairline text-ink focus:ring-ink/20" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-form.button type="submit">{{ __('Save email rules') }}</x-form.button>
        </x-ui.card>
    </form>

    <form wire:submit="saveDemoNotice">
        <x-ui.card class="space-y-4">
            <div>
                <h2 class="text-sm font-semibold text-ink">{{ __('Demo warning') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('When this is on, every outgoing email starts with a highlighted note that the message comes from this thesis demo and should be ignored.') }}</p>
            </div>
            <label class="flex items-start gap-4 text-sm text-ink">
                <input type="checkbox" wire:model="demoNotice" class="mt-0.5 rounded border-hairline text-ink focus:ring-ink/20" />
                <span>{{ __('Add a demo warning to every email') }}</span>
            </label>
            <x-form.button type="submit">{{ __('Save demo warning') }}</x-form.button>
        </x-ui.card>
    </form>
</div>
