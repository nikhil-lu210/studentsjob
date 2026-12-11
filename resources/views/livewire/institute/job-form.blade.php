<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('institute.vacancies') }}" wire:navigate class="text-xs font-mono text-muted underline underline-offset-4">← {{ __('Back to vacancies') }}</a>
        <span class="font-mono text-[11px] text-muted uppercase">{{ $previewing ? __('Preview') : ($hash ? __('Edit draft') : __('New listing')) }}</span>
    </div>

    @if ($previewing)
        <x-ui.card class="space-y-4">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $title }}</h1>
            <p class="text-sm text-muted">
                <span class="font-medium text-ink">{{ $selectedEmployer?->company_name }}</span>
                · {{ $location }} · {{ $scheduled_hours_per_week }} hrs/wk
            </p>
            <p class="text-sm text-ink/90 leading-relaxed whitespace-pre-wrap">{{ $description }}</p>
            <div class="flex flex-wrap gap-2 border-t border-hairline pt-4">
                <button type="button" wire:click="backToEdit" class="px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">{{ __('Back to edit') }}</button>
                <button type="button" wire:click="publish" class="px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Publish now') }}</button>
            </div>
        </x-ui.card>
    @else
        <x-ui.card class="space-y-5">
            <div class="space-y-1">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $hash ? __('Edit listing') : __('Post a job for an employer') }}</h1>
                <p class="text-sm text-muted">{{ __('Create and publish listings only for employers with an accepted collaboration. You can publish or unpublish only jobs your Career Office created.') }}</p>
            </div>

            @if ($errors->any())
                <div class="p-3.5 rounded-xl border border-hairline bg-subtle text-xs font-mono text-ink">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="space-y-4">
                <div class="space-y-1.5">
                    <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Employer') }}</label>
                    <select wire:model="employer_id" @disabled($hash !== null) class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg disabled:opacity-60">
                        <option value="">{{ __('Select employer') }}</option>
                        @foreach ($partners as $partner)
                            <option value="{{ $partner->id }}">{{ $partner->company_name }}</option>
                        @endforeach
                    </select>
                    @error('employer_id') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Title') }}</label>
                    <input type="text" wire:model="title" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg" />
                    @error('title') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Sector') }}</label>
                        <select wire:model="sector_id" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg">
                            <option value="">{{ __('Select sector') }}</option>
                            @foreach ($sectors as $sector)
                                <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                            @endforeach
                        </select>
                        @error('sector_id') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Type') }}</label>
                        <select wire:model="employment_type" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg">
                            @foreach ($employmentTypes as $type)
                                <option value="{{ $type->value }}">{{ $type->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="inline-flex items-center gap-2 text-sm text-ink">
                        <input type="checkbox" wire:model.live="is_unpaid" class="rounded border-hairline" />
                        {{ __('Unpaid role') }}
                    </label>
                </div>

                @unless ($is_unpaid)
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Pay min (EUR)') }}</label>
                            <input type="number" step="0.01" wire:model="pay_min" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg" />
                            @error('pay_min') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-1.5">
                            <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Pay max (optional)') }}</label>
                            <input type="number" step="0.01" wire:model="pay_max" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Pay period') }}</label>
                            <select wire:model="pay_period" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg">
                                @foreach ($payPeriods as $period)
                                    <option value="{{ $period->value }}">{{ $period->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                @endunless

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Weekly hours') }}</label>
                        <input type="number" wire:model="scheduled_hours_per_week" min="1" max="48" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg" />
                        @error('scheduled_hours_per_week') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Application deadline') }}</label>
                        <input type="date" wire:model="ends_on" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg" />
                        @error('ends_on') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Work days') }}</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($workDayOptions as $day)
                            <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-mono border border-hairline rounded-lg">
                                <input type="checkbox" wire:model="work_days" value="{{ $day }}" />
                                {{ strtoupper($day) }}
                            </label>
                        @endforeach
                    </div>
                    @error('work_days') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Starts at') }}</label>
                        <input type="time" wire:model="work_starts_at" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Ends at') }}</label>
                        <input type="time" wire:model="work_ends_at" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg" />
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Location') }}</label>
                    <input type="text" wire:model="location" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg" />
                    @error('location') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Description') }}</label>
                    <textarea wire:model="description" rows="8" class="w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg"></textarea>
                    @error('description') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex flex-wrap gap-2 border-t border-hairline pt-4">
                <button type="button" wire:click="saveDraft" class="px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">{{ __('Save draft') }}</button>
                <button type="button" wire:click="preview" class="px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">{{ __('Preview') }}</button>
                <button type="button" wire:click="publish" class="px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Publish') }}</button>
            </div>
        </x-ui.card>
    @endif
</div>
