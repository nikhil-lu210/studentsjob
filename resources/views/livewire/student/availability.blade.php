<div class="max-w-3xl mx-auto space-y-6">
    <div class="space-y-2">
        <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Your week') }}</span>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Work availability') }}</h1>
        <p class="text-sm text-muted leading-relaxed">
            {{ __('Add the times you can work on each day. You can suggest free periods from your published class routine, then confirm them before they are saved. Only you and your Career Office can see this.') }}
        </p>
    </div>

    <x-ui.card class="space-y-5">
        @if ($errors->any())
            <div class="p-3.5 rounded-xl border border-hairline bg-subtle text-xs font-mono text-ink">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="space-y-3">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-ink">{{ __('Availability periods') }} ({{ count($periods) }}/{{ $maxPeriods }})</h2>
                <button type="button" wire:click="addPeriod" class="text-xs font-mono underline underline-offset-4" @disabled(count($periods) >= $maxPeriods)>
                    {{ __('Add period') }}
                </button>
            </div>

            @forelse ($periods as $index => $period)
                <div wire:key="availability-period-{{ $index }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-end border border-hairline rounded-xl p-3">
                    <div class="sm:col-span-4 space-y-1">
                        <x-form.label>{{ __('Day') }}</x-form.label>
                        <x-form.nice-select
                            model="periods.{{ $index }}.day"
                            :value="$period['day']"
                            :options="collect($weekdays)->map(fn ($day) => ['value' => $day, 'label' => $weekdayLabels[$day]])->values()->all()"
                        />
                    </div>
                    <div class="sm:col-span-3 space-y-1">
                        <x-form.label>{{ __('Start') }}</x-form.label>
                        <x-form.time
                            model="periods.{{ $index }}.starts_at"
                            :value="$period['starts_at']"
                            :placeholder="__('Start time')"
                        />
                    </div>
                    <div class="sm:col-span-3 space-y-1">
                        <x-form.label>{{ __('End') }}</x-form.label>
                        <x-form.time
                            model="periods.{{ $index }}.ends_at"
                            :value="$period['ends_at']"
                            :placeholder="__('End time')"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <button type="button" wire:click="removePeriod({{ $index }})" class="text-xs font-mono text-muted underline">{{ __('Remove') }}</button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-muted">{{ __('No availability periods yet.') }}</p>
            @endforelse
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="button" wire:click="save" class="px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">
                {{ __('Save availability') }}
            </button>
            <button type="button" wire:click="suggest" class="px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">
                {{ __('Suggest free periods') }}
            </button>
        </div>
    </x-ui.card>

    @if ($suggestionOpen)
        <x-ui.card class="space-y-4">
            <div>
                <h2 class="text-sm font-semibold text-ink">{{ __('Suggested free periods') }}</h2>
                <p class="mt-1 text-sm text-muted">
                    {{ __('Suggested times between :start and :end. Published classes are left out when a routine applies. Review them, remove any you cannot work, then confirm. Nothing is saved until you confirm.', ['start' => $dayStart, 'end' => $dayEnd]) }}
                </p>
            </div>

            @forelse ($suggested as $index => $period)
                <div class="flex items-center justify-between gap-3 border border-hairline rounded-xl px-3 py-2">
                    <p class="text-sm text-ink">
                        {{ $weekdayLabels[$period['day']] ?? $period['day'] }}
                        · {{ $period['starts_at'] }}–{{ $period['ends_at'] }}
                    </p>
                    <button type="button" wire:click="removeSuggested({{ $index }})" class="text-xs font-mono text-muted underline">{{ __('Remove') }}</button>
                </div>
            @empty
                <p class="text-sm text-muted">{{ __('No free periods were found in the suggestion window.') }}</p>
            @endforelse

            <button type="button" wire:click="confirmSuggestion" class="px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">
                {{ __('Confirm suggested periods') }}
            </button>
        </x-ui.card>
    @endif
</div>
