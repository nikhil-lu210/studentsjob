<div class="max-w-3xl mx-auto space-y-6">
    <div class="space-y-2">
        <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Your week') }}</span>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Class timetable') }}</h1>
        <p class="text-sm text-muted leading-relaxed">
            {{ __('Enter your weekly classes for the current term. Timetables are self-declared and private. Compliance results are a research prototype reading of the rules — not legal advice.') }}
        </p>
    </div>

    @unless ($hasInstitution)
        <x-ui.card class="border-amber-200 bg-amber-50/80 space-y-2">
            <p class="text-sm text-amber-950">{{ __('Your account is not linked to an institution. Contact the Career Office before saving a timetable.') }}</p>
        </x-ui.card>
    @endunless

    <x-ui.card class="space-y-5">
        @if ($errors->any())
            <div class="p-3.5 rounded-xl border border-hairline bg-subtle text-xs font-mono text-ink">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="rounded-xl border border-hairline bg-subtle/70 px-4 py-3 text-sm text-ink">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('First-semester status') }}</p>
            <p class="mt-1">
                {{ $isFirstSemester ? __('Yes — set by the Career Office') : __('No — set by the Career Office') }}
            </p>
            <p class="mt-1 text-xs text-muted">{{ __('Only the Career Office can change this. It is visible to them on your staff record.') }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form.field>
                <x-form.label>{{ __('Academic term') }}</x-form.label>
                <x-form.nice-select
                    model="academic_term_id"
                    :value="$academic_term_id"
                    :placeholder="__('Select term')"
                    :disabled="! $hasInstitution"
                    :options="$terms->map(fn ($term) => ['value' => $term->id, 'label' => $term->name])->values()->all()"
                />
                <x-form.error name="academic_term_id" />
            </x-form.field>
            <x-form.field>
                <x-form.label>{{ __('Self-declared hours worked elsewhere / week') }}</x-form.label>
                <x-form.input type="number" min="0" max="48" wire:model="outside_hours_per_week" :disabled="! $hasInstitution" />
                <p class="text-xs text-muted">{{ __('Self-declared. These hours count toward your weekly cap.') }}</p>
                <x-form.error name="outside_hours_per_week" />
            </x-form.field>
        </div>

        <div class="space-y-3">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-ink">{{ __('Class blocks') }} ({{ count($classSlots) }}/{{ $maxSlots }})</h2>
                <button type="button" wire:click="addSlot" class="text-xs font-mono underline underline-offset-4" @disabled(count($classSlots) >= $maxSlots || ! $hasInstitution)>
                    {{ __('Add class') }}
                </button>
            </div>

            @forelse ($classSlots as $index => $slot)
                <div wire:key="class-slot-{{ $index }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-end border border-hairline rounded-xl p-3">
                    <div class="sm:col-span-3 space-y-1">
                        <x-form.label>{{ __('Day') }}</x-form.label>
                        <x-form.nice-select
                            model="classSlots.{{ $index }}.day"
                            :value="$slot['day']"
                            :disabled="! $hasInstitution"
                            :options="collect($weekdays)->map(fn ($day) => ['value' => $day, 'label' => $weekdayLabels[$day]])->values()->all()"
                        />
                    </div>
                    <div class="sm:col-span-2 space-y-1">
                        <x-form.label>{{ __('Start') }}</x-form.label>
                        <x-form.time
                            model="classSlots.{{ $index }}.starts_at"
                            :value="$slot['starts_at']"
                            :disabled="! $hasInstitution"
                            :placeholder="__('Start time')"
                        />
                    </div>
                    <div class="sm:col-span-2 space-y-1">
                        <x-form.label>{{ __('End') }}</x-form.label>
                        <x-form.time
                            model="classSlots.{{ $index }}.ends_at"
                            :value="$slot['ends_at']"
                            :disabled="! $hasInstitution"
                            :placeholder="__('End time')"
                        />
                    </div>
                    <div class="sm:col-span-4 space-y-1">
                        <x-form.label>{{ __('Label (optional)') }}</x-form.label>
                        <x-form.input type="text" wire:model="classSlots.{{ $index }}.label" :disabled="! $hasInstitution" />
                    </div>
                    <div class="sm:col-span-1">
                        <button type="button" wire:click="removeSlot({{ $index }})" class="text-xs font-mono text-muted underline">{{ __('Remove') }}</button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-muted">{{ __('No class blocks yet.') }}</p>
            @endforelse
        </div>

        <button type="button" wire:click="save" class="px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl" @disabled(! $hasInstitution)>
            {{ __('Save timetable') }}
        </button>
    </x-ui.card>
</div>
