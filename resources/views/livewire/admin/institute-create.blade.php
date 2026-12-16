<div class="mx-auto max-w-2xl space-y-5">
    <a href="{{ route('admin.institutes') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('← All institutes') }}</a>
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Create institute') }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('Create the campus and the career office account that signs in for it.') }}</p>
    </div>
    <form wire:submit="save" class="space-y-4 rounded-2xl border border-hairline bg-paper p-5 shadow-card sm:p-6">
        <x-form.field>
            <x-form.label required>{{ __('Institute name') }}</x-form.label>
            <x-form.input wire:model="name" />
            <x-form.error name="name" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Email domain') }}</x-form.label>
            <x-form.input wire:model.live="domain" placeholder="nup.ac.cy" />
            <p class="mt-1 text-xs text-muted">{{ __('Host only, without @.') }}</p>
            <x-form.error name="domain" />
        </x-form.field>
        <x-form.field>
            <x-form.label>{{ __('Desk name') }}</x-form.label>
            <x-form.input wire:model="supportLabel" placeholder="{{ __('Career office') }}" />
            <x-form.error name="supportLabel" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Career office name') }}</x-form.label>
            <x-form.input wire:model="officerName" />
            <x-form.error name="officerName" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Career office email') }}</x-form.label>
            <div class="flex overflow-hidden rounded-lg border border-hairline focus-within:border-ink">
                <input
                    type="text"
                    wire:model="officerEmailLocal"
                    placeholder="career"
                    class="min-w-0 flex-1 border-0 bg-paper px-3.5 py-2.5 text-sm focus:outline-none"
                />
                <span class="shrink-0 whitespace-nowrap border-l border-hairline bg-subtle px-3 py-2.5 font-mono text-sm text-muted">{{ trim($domain) !== '' ? '@'.ltrim(trim($domain), '@') : '@…' }}</span>
            </div>
            <x-form.error name="officerEmailLocal" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Temporary password') }}</x-form.label>
            <x-form.input type="password" wire:model="password" />
            <x-form.error name="password" />
        </x-form.field>
        <x-form.button type="submit">{{ __('Create institute') }}</x-form.button>
    </form>
</div>
