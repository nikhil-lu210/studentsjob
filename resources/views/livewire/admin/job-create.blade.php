<div class="mx-auto max-w-3xl space-y-6">
    <a href="{{ route('admin.jobs') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('← Vacancies') }}</a>
    <x-ui.card class="space-y-5">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Create vacancy') }}</h1>
            <p class="mt-1 text-sm text-muted">{{ __('The listing belongs to the employer you choose. Publish it now, or save a draft.') }}</p>
        </div>
        @if ($errors->any())
            <div class="rounded-xl border border-hairline bg-subtle p-3.5 font-mono text-xs text-ink">{{ $errors->first() }}</div>
        @endif
        <x-form.field>
            <x-form.label required>{{ __('Employer') }}</x-form.label>
            <x-form.select2
                model="employerId"
                :value="$employerId"
                :placeholder="__('Select employer')"
                :options="$employers->map(fn ($employer) => ['value' => $employer->id, 'label' => $employer->company_name])->values()->all()"
            />
            <x-form.error name="employerId" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Title') }}</x-form.label>
            <x-form.input wire:model="title" />
            <x-form.error name="title" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Sector') }}</x-form.label>
            <x-form.select2-tags
                model="sector_id"
                :value="$sector_id"
                :placeholder="__('Select or type a sector')"
                :options="$sectors->map(fn ($sector) => ['value' => $sector->id, 'label' => $sector->name])->values()->all()"
            />
            <x-form.error name="sector_id" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Role') }}</x-form.label>
            <x-form.choice-group
                model="employment_type"
                :value="$employment_type"
                :options="collect($employmentTypes)->map(fn ($type) => ['value' => $type->value, 'label' => $type->label()])->values()->all()"
            />
            <x-form.error name="employment_type" />
        </x-form.field>
        @if ($employment_type === \App\Enums\EmploymentType::Internship->value)
            <div class="flex flex-wrap gap-2">
                <button type="button" wire:click="$set('is_unpaid', false)" @class(['rounded-lg border px-3.5 py-2 text-sm', 'border-ink bg-ink text-paper' => ! $is_unpaid, 'border-hairline bg-paper text-ink' => $is_unpaid])>{{ __('Paid') }}</button>
                <button type="button" wire:click="$set('is_unpaid', true)" @class(['rounded-lg border px-3.5 py-2 text-sm', 'border-ink bg-ink text-paper' => $is_unpaid, 'border-hairline bg-paper text-ink' => ! $is_unpaid])>{{ __('Unpaid') }}</button>
            </div>
        @endif
        @unless ($employment_type === \App\Enums\EmploymentType::Internship->value && $is_unpaid)
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <x-form.field>
                    <x-form.label required>{{ __('Pay min (EUR)') }}</x-form.label>
                    <x-form.input type="number" step="0.01" wire:model="pay_min" />
                    <x-form.error name="pay_min" />
                </x-form.field>
                <x-form.field>
                    <x-form.label>{{ __('Pay max (optional)') }}</x-form.label>
                    <x-form.input type="number" step="0.01" wire:model="pay_max" />
                    <x-form.error name="pay_max" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Pay period') }}</x-form.label>
                    <x-form.nice-select model="pay_period" :value="$pay_period" :options="collect($payPeriods)->map(fn ($period) => ['value' => $period->value, 'label' => $period->label()])->values()->all()" />
                    <x-form.error name="pay_period" />
                </x-form.field>
            </div>
        @endunless
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-form.field>
                <x-form.label required>{{ __('Weekly hours') }}</x-form.label>
                <x-form.input type="number" min="1" max="48" wire:model="scheduled_hours_per_week" />
                <x-form.error name="scheduled_hours_per_week" />
            </x-form.field>
            <x-form.field>
                <x-form.label required>{{ __('People to hire') }}</x-form.label>
                <x-form.input type="number" min="1" max="99" wire:model="positions_to_fill" />
                <x-form.error name="positions_to_fill" />
            </x-form.field>
            <x-form.field>
                <x-form.label required>{{ __('Application deadline') }}</x-form.label>
                <x-form.date model="ends_on" :value="$ends_on" :min="now()->toDateString()" :placeholder="__('Select deadline')" />
                <x-form.error name="ends_on" />
            </x-form.field>
        </div>
        <x-form.field>
            <x-form.label required>{{ __('Work days') }}</x-form.label>
            <div class="flex flex-wrap gap-2">
                @foreach ($workDayOptions as $day)
                    <label class="inline-flex items-center gap-1.5 rounded-lg border border-hairline px-2.5 py-1.5 font-mono text-xs">
                        <input type="checkbox" wire:model="work_days" value="{{ $day }}" class="rounded border-hairline" />
                        {{ strtoupper($day) }}
                    </label>
                @endforeach
            </div>
            <x-form.error name="work_days" />
        </x-form.field>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-form.field>
                <x-form.label required>{{ __('Starts at') }}</x-form.label>
                <x-form.time model="work_starts_at" :value="$work_starts_at" :placeholder="__('Start time')" />
                <x-form.error name="work_starts_at" />
            </x-form.field>
            <x-form.field>
                <x-form.label required>{{ __('Ends at') }}</x-form.label>
                <x-form.time model="work_ends_at" :value="$work_ends_at" :placeholder="__('End time')" />
                <x-form.error name="work_ends_at" />
            </x-form.field>
        </div>
        <p class="text-xs text-muted">{{ __('Shifts must start and end on the same day. Overnight shifts cannot be posted.') }}</p>
        <x-form.field>
            <x-form.label required>{{ __('Location') }}</x-form.label>
            <x-form.input wire:model="location" />
            <x-form.error name="location" />
        </x-form.field>
        <x-form.field>
            <x-form.label required>{{ __('Description') }}</x-form.label>
            <x-form.textarea wire:model="description" rows="6" />
            <x-form.error name="description" />
        </x-form.field>
        <x-job.skills-fields :required-skill-ids="$requiredSkillIds" :preferred-skill-ids="$preferredSkillIds" :catalogue-skills="$catalogueSkills" :locked="$skillsLocked" />
        <div class="flex flex-wrap gap-2 border-t border-hairline pt-4">
            <x-form.button type="button" wire:click="saveDraft" variant="secondary">{{ __('Save draft') }}</x-form.button>
            <x-form.button type="button" wire:click="publish">{{ __('Publish') }}</x-form.button>
        </div>
    </x-ui.card>
</div>
