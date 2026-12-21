<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('institute.vacancies') }}" wire:navigate class="text-xs font-mono text-muted underline underline-offset-4">← {{ __('Back to vacancies') }}</a>
        <span class="font-mono text-[11px] uppercase text-muted">{{ $previewing ? __('Preview') : ($hash ? __('Edit draft') : __('New listing')) }}</span>
    </div>

    @if ($previewing)
        <x-ui.card class="space-y-4">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $title }}</h1>
            <p class="text-sm text-muted">
                <span class="font-medium text-ink">{{ $unregistered_company ? $company_name : ($selectedEmployer?->company_name ?? $company_name) }}</span>
                · {{ $location }}
                · {{ \App\Enums\EmploymentType::tryFrom($employment_type)?->kindLabel($is_unpaid) }}
                · {{ __(':hours hrs/wk', ['hours' => $scheduled_hours_per_week]) }} · {{ trans_choice(':count place|:count places', $positions_to_fill, ['count' => $positions_to_fill]) }}
            </p>
            <p class="whitespace-pre-wrap text-sm leading-relaxed text-ink/90">{{ $description }}</p>
            @if ($this->skillPreviewRows() !== [])
                <div class="flex flex-wrap gap-2">
                    @foreach ($this->skillPreviewRows() as $row)
                        @if ($row['name'])
                            <x-ui.badge :tone="$row['importance'] === 'required' ? 'ink' : 'subtle'">
                                {{ $row['name'] }} · {{ $row['importance'] === 'required' ? __('Required') : __('Preferred') }}
                            </x-ui.badge>
                        @endif
                    @endforeach
                </div>
            @endif
            <div class="flex flex-wrap gap-2 border-t border-hairline pt-4">
                <button type="button" wire:click="backToEdit" class="rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs">{{ __('Back to edit') }}</button>
                <button type="button" wire:click="publish" class="rounded-xl bg-ink px-4 py-2.5 font-mono text-xs text-paper">{{ __('Publish now') }}</button>
            </div>
        </x-ui.card>
    @else
        <x-ui.card class="space-y-5">
            <div class="space-y-1">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ $hash ? __('Edit listing') : __('Post a job for an employer') }}</h1>
                <p class="text-sm text-muted">{{ __('Post for any company. If they have no portal account, enter the name only. Students at this institution can see Career Office posts. Only you or a Super Admin can edit a post you create.') }}</p>
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-hairline bg-subtle p-3.5 font-mono text-xs text-ink">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="space-y-4">
                <x-form.checkbox wire:model.live="unregistered_company" :disabled="$hash !== null">
                    {{ __('Company is not registered in the portal') }}
                </x-form.checkbox>

                @if ($unregistered_company)
                    <x-form.field>
                        <x-form.label required>{{ __('Company name') }}</x-form.label>
                        <x-form.input wire:model="company_name" :disabled="$hash !== null" placeholder="{{ __('e.g. Harbour Café') }}" />
                        <x-form.error name="company_name" />
                    </x-form.field>
                @else
                    <x-form.field>
                        <x-form.label required>{{ __('Registered employer') }}</x-form.label>
                        <x-form.select2
                            model="employer_id"
                            :value="$employer_id"
                            :disabled="$hash !== null"
                            :placeholder="__('Select employer')"
                            :options="$partners->map(fn ($partner) => ['value' => $partner->id, 'label' => $partner->company_name])->values()->all()"
                        />
                        <x-form.error name="employer_id" />
                    </x-form.field>
                @endif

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
                    @if ($employment_type === \App\Enums\EmploymentType::Internship->value)
                        <p class="mt-2 text-xs text-muted">{{ __('When a student accepts, the Career Office confirms the match before the hours count.') }}</p>
                    @endif
                </x-form.field>

                @if ($employment_type === \App\Enums\EmploymentType::Internship->value)
                <x-form.field>
                    <x-form.label required>{{ __('Pay') }}</x-form.label>
                    <div class="flex flex-wrap gap-2" role="radiogroup">
                        <button
                            type="button"
                            wire:click="$set('is_unpaid', false)"
                            aria-pressed="{{ $is_unpaid ? 'false' : 'true' }}"
                            @class([
                                'rounded-lg border px-3.5 py-2 text-sm transition-colors',
                                'border-ink bg-ink text-paper' => ! $is_unpaid,
                                'border-hairline bg-paper text-ink hover:border-ink' => $is_unpaid,
                            ])
                        >{{ __('Paid') }}</button>
                        <button
                            type="button"
                            wire:click="$set('is_unpaid', true)"
                            aria-pressed="{{ $is_unpaid ? 'true' : 'false' }}"
                            @class([
                                'rounded-lg border px-3.5 py-2 text-sm transition-colors',
                                'border-ink bg-ink text-paper' => $is_unpaid,
                                'border-hairline bg-paper text-ink hover:border-ink' => ! $is_unpaid,
                            ])
                        >{{ __('Unpaid') }}</button>
                    </div>
                </x-form.field>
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
                            <x-form.nice-select
                                model="pay_period"
                                :value="$pay_period"
                                :options="collect($payPeriods)->map(fn ($period) => ['value' => $period->value, 'label' => $period->label()])->values()->all()"
                            />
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
                        <p class="mt-1 text-xs text-muted">{{ __('The post closes for other candidates once this many people are hired.') }}</p>
                    </x-form.field>
                    <x-form.field>
                        <x-form.label required>{{ __('Application deadline') }}</x-form.label>
                        <x-form.date
                            model="ends_on"
                            :value="$ends_on"
                            :min="now()->toDateString()"
                            :placeholder="__('Select deadline')"
                        />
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
                        <x-form.time
                            model="work_starts_at"
                            :value="$work_starts_at"
                            :placeholder="__('Start time')"
                        />
                        <x-form.error name="work_starts_at" />
                    </x-form.field>
                    <x-form.field>
                        <x-form.label required>{{ __('Ends at') }}</x-form.label>
                        <x-form.time
                            model="work_ends_at"
                            :value="$work_ends_at"
                            :placeholder="__('End time')"
                        />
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
                    <x-form.textarea wire:model="description" rows="8" />
                    <x-form.error name="description" />
                </x-form.field>

                <x-job.skills-fields :required-skill-ids="$requiredSkillIds" :preferred-skill-ids="$preferredSkillIds" :catalogue-skills="$catalogueSkills" :locked="$skillsLocked" />
            </div>

            <div class="flex flex-wrap gap-2 border-t border-hairline pt-4">
                <button type="button" wire:click="saveDraft" class="rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs">{{ __('Save draft') }}</button>
                <button type="button" wire:click="preview" class="rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs">{{ __('Preview') }}</button>
                <button type="button" wire:click="publish" class="rounded-xl bg-ink px-4 py-2.5 font-mono text-xs text-paper">{{ __('Publish') }}</button>
            </div>
        </x-ui.card>
    @endif
</div>
