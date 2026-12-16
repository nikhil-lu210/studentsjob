<div class="mx-auto max-w-2xl space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Assign a student') }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('Create a student account on your institution domain. They can sign in and finish their profile.') }}</p>
    </div>

    <x-ui.card class="space-y-4">
        <x-form.field>
            <x-form.label required>{{ __('Full name') }}</x-form.label>
            <x-form.input wire:model="name" />
            <x-form.error name="name" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Email') }}</x-form.label>
            <div class="flex items-center gap-2">
                <x-form.input wire:model="emailLocal" class="min-w-0 flex-1" placeholder="{{ __('name') }}" />
                <span class="shrink-0 font-mono text-sm text-muted">{{ '@'.($domain ?: __('your-domain')) }}</span>
            </div>
            <x-form.error name="emailLocal" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Student ID') }}</x-form.label>
            <x-form.input wire:model="studentId" />
            <x-form.error name="studentId" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Temporary password') }}</x-form.label>
            <x-form.input type="password" wire:model="password" />
            <x-form.error name="password" />
        </x-form.field>
        <button
            type="button"
            wire:click="save"
            class="inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper shadow-soft transition-opacity hover:opacity-90"
        >
            {{ __('Assign student') }}
        </button>
    </x-ui.card>
</div>
