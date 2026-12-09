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
            <div class="space-y-1.5">
                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Academic term') }}</label>
                <select wire:model="academic_term_id" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg" @disabled(! $hasInstitution)>
                    <option value="">{{ __('Select term') }}</option>
                    @foreach ($terms as $term)
                        <option value="{{ $term->id }}">{{ $term->name }}</option>
                    @endforeach
                </select>
                @error('academic_term_id') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-1.5">
                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Self-declared hours worked elsewhere / week') }}</label>
                <input type="number" min="0" max="48" wire:model="outside_hours_per_week" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg" @disabled(! $hasInstitution) />
                <p class="text-xs text-muted">{{ __('Self-declared. These hours count toward your weekly cap.') }}</p>
                @error('outside_hours_per_week') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-3">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-ink">{{ __('Class blocks') }} ({{ count($slots) }}/{{ $maxSlots }})</h2>
                <button type="button" wire:click="addSlot" class="text-xs font-mono underline underline-offset-4" @disabled(count($slots) >= $maxSlots || ! $hasInstitution)>
                    {{ __('Add class') }}
                </button>
            </div>

            @forelse ($slots as $index => $slot)
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-end border border-hairline rounded-xl p-3">
                    <div class="sm:col-span-3 space-y-1">
                        <label class="block font-mono text-[10px] uppercase text-muted">{{ __('Day') }}</label>
                        <select wire:model="slots.{{ $index }}.day" class="w-full px-2.5 py-2 text-sm border border-hairline rounded-lg">
                            @foreach ($weekdays as $day)
                                <option value="{{ $day }}">{{ $weekdayLabels[$day] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 space-y-1">
                        <label class="block font-mono text-[10px] uppercase text-muted">{{ __('Start') }}</label>
                        <input type="time" wire:model="slots.{{ $index }}.starts_at" class="w-full px-2.5 py-2 text-sm border border-hairline rounded-lg" />
                    </div>
                    <div class="sm:col-span-2 space-y-1">
                        <label class="block font-mono text-[10px] uppercase text-muted">{{ __('End') }}</label>
                        <input type="time" wire:model="slots.{{ $index }}.ends_at" class="w-full px-2.5 py-2 text-sm border border-hairline rounded-lg" />
                    </div>
                    <div class="sm:col-span-4 space-y-1">
                        <label class="block font-mono text-[10px] uppercase text-muted">{{ __('Label (optional)') }}</label>
                        <input type="text" wire:model="slots.{{ $index }}.label" class="w-full px-2.5 py-2 text-sm border border-hairline rounded-lg" />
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
