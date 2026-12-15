<div class="mx-auto max-w-2xl space-y-5">
    <a href="{{ route('admin.employers') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('← All employers') }}</a>
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Create employer') }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('The company is approved immediately. Add campuses from the employer page.') }}</p>
    </div>
    <form wire:submit="save" class="space-y-4 rounded-2xl border border-hairline bg-paper p-5 shadow-card sm:p-6">
        <x-form.field>
            <x-form.label required>{{ __('Company') }}</x-form.label>
            <x-form.input wire:model="companyName" />
            <x-form.error name="companyName" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Registration ID') }}</x-form.label>
            <x-form.input wire:model="registrationId" />
            <x-form.error name="registrationId" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Phone') }}</x-form.label>
            <x-form.input wire:model="phone" />
            <x-form.error name="phone" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Contact name') }}</x-form.label>
            <x-form.input wire:model="contactName" />
            <x-form.error name="contactName" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Email') }}</x-form.label>
            <x-form.input type="email" wire:model="email" />
            <x-form.error name="email" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Temporary password') }}</x-form.label>
            <x-form.input type="password" wire:model="password" />
            <x-form.error name="password" />
        </x-form.field>
        <x-form.button type="submit">{{ __('Create employer') }}</x-form.button>
    </form>
</div>
