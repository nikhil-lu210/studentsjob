<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex justify-between items-end gap-4">
        <div>
            <h1 class="text-2xl font-semibold">{{ __('Academic calendar') }}</h1>
            <p class="text-sm text-muted mt-2">{{ __('Terms and teaching periods used for compliance scheduling.') }}</p>
        </div>
        <button type="button" wire:click="openCreateTerm" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Add term') }}</button>
    </div>

    @forelse ($terms as $term)
        <x-ui.card class="space-y-3">
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-semibold">{{ $term->name }}</p>
                    <p class="text-xs text-muted">{{ $term->starts_on->toDateString() }} – {{ $term->ends_on->toDateString() }}</p>
                </div>
                <button type="button" wire:click="openEditTerm({{ $term->id }})" class="text-xs font-mono underline">{{ __('Edit') }}</button>
            </div>
            <ul class="text-xs space-y-1 border-t border-hairline pt-3">
                @foreach ($term->periods as $period)
                    <li class="flex justify-between">
                        <span>{{ $period->label }} ({{ $period->kind->label() }})</span>
                        <button type="button" wire:click="openEditPeriod({{ $period->id }})" class="underline font-mono">{{ __('Edit') }}</button>
                    </li>
                @endforeach
            </ul>
            <button type="button" wire:click="openCreatePeriod({{ $term->id }})" class="text-xs font-mono underline">{{ __('Add period') }}</button>
        </x-ui.card>
    @empty
        <x-ui.card class="text-center py-10 text-muted">
            <p>{{ __('No academic terms yet.') }}</p>
            <button type="button" wire:click="openCreateTerm" class="mt-3 text-xs font-mono underline">{{ __('Create your first term →') }}</button>
        </x-ui.card>
    @endforelse

    @if ($termModalOpen)
        <x-ui.card class="space-y-3">
            <input wire:model="termName" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="{{ __('Term name') }}" />
            <div class="grid grid-cols-2 gap-2">
                <input type="date" wire:model="termStartsOn" class="border border-hairline rounded-lg px-3 py-2 text-sm" />
                <input type="date" wire:model="termEndsOn" class="border border-hairline rounded-lg px-3 py-2 text-sm" />
            </div>
            <label class="text-xs flex items-center gap-2"><input type="checkbox" wire:model="termIsActive" /> {{ __('Active term') }}</label>
            <button type="button" wire:click="saveTerm" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Save term') }}</button>
        </x-ui.card>
    @endif

    @if ($periodModalOpen)
        <x-ui.card class="space-y-3">
            <input wire:model="periodLabel" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="{{ __('Period label') }}" />
            <select wire:model="periodKind" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm">
                @foreach (\App\Enums\AcademicPeriodKind::cases() as $kind)
                    <option value="{{ $kind->value }}">{{ $kind->label() }}</option>
                @endforeach
            </select>
            <div class="grid grid-cols-2 gap-2">
                <input type="date" wire:model="periodStartsOn" class="border border-hairline rounded-lg px-3 py-2 text-sm" />
                <input type="date" wire:model="periodEndsOn" class="border border-hairline rounded-lg px-3 py-2 text-sm" />
            </div>
            <button type="button" wire:click="savePeriod" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Save period') }}</button>
        </x-ui.card>
    @endif
</div>