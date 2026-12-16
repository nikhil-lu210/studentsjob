@php
    $selectedInstitution = $institutions->firstWhere('id', (int) $institutionId);
    $domain = $selectedInstitution?->domain;
@endphp

<div class="mx-auto max-w-2xl space-y-5">
    <a href="{{ route('admin.students') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('← All students') }}</a>
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Create student') }}</h1>
        <p class="mt-1.5 text-sm text-muted">{{ __('The email uses the institute domain. They can sign in and finish the profile.') }}</p>
    </div>
    <form wire:submit="save" class="space-y-4 rounded-2xl border border-hairline bg-paper p-5 shadow-card sm:p-6">
        <x-form.field>
            <x-form.label required>{{ __('Institute') }}</x-form.label>
            <x-form.select2
                model="institutionId"
                live
                :value="$institutionId"
                :placeholder="__('Choose an institute')"
                :options="$institutions->map(fn ($institution) => ['value' => $institution->id, 'label' => $institution->name.($institution->domain ? ' · '.$institution->domain : '')])->values()->all()"
            />
            <x-form.error name="institutionId" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Full name') }}</x-form.label>
            <x-form.input wire:model="name" />
            <x-form.error name="name" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('University email') }}</x-form.label>
            <div class="flex overflow-hidden rounded-lg border border-hairline focus-within:border-ink">
                <input
                    type="text"
                    wire:model="emailLocal"
                    placeholder="{{ __('name') }}"
                    class="min-w-0 flex-1 border-0 bg-paper px-3.5 py-2.5 text-sm focus:outline-none"
                />
                <span class="shrink-0 whitespace-nowrap border-l border-hairline bg-subtle px-3 py-2.5 font-mono text-sm text-muted">{{ $domain ? '@'.$domain : '@…' }}</span>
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
        <x-form.button type="submit">{{ __('Create student') }}</x-form.button>
    </form>
</div>
