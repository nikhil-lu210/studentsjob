@php
    $totalSteps = 6;
    $inputClass = 'w-full px-3.5 py-2.5 text-sm text-ink bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors';
    $selectClass = 'w-full px-3.5 py-2.5 text-sm text-ink bg-paper border border-hairline rounded-lg shadow-soft focus:border-ink focus:outline-none transition-colors';
    $checkboxClass = 'rounded border-hairline text-ink focus:ring-ink';
@endphp

<div class="space-y-5">
    <div class="space-y-2">
        <p class="font-mono text-[11px] uppercase tracking-wider text-muted">
            {{ __('Step :current of :total', ['current' => $onboardingStep, 'total' => $totalSteps]) }}
            · {{ $progressPercent }}%
        </p>
        <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-ink">
            {{ __('Complete your student profile') }}
        </h1>
        <p class="text-sm text-muted max-w-xl leading-relaxed">
            {{ __('Finish each step to unlock the student portal. You can save a draft and come back anytime.') }}
        </p>
    </div>

    {{-- Compact progress --}}
    <div class="space-y-3" data-test="onboarding-step-nav">
        <div class="h-1.5 w-full overflow-hidden rounded-full bg-hairline">
            <div class="h-full rounded-full bg-ink transition-all duration-300" style="width: {{ $progressPercent }}%"></div>
        </div>
        <div class="flex flex-wrap gap-1.5">
            @foreach ($stepLabels as $step => $label)
                <button
                    type="button"
                    wire:click="goToStep({{ $step }})"
                    @class([
                        'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-mono transition-all',
                        'border-ink bg-ink text-paper' => $onboardingStep === $step,
                        'border-hairline bg-paper text-ink hover:border-ink' => $onboardingStep !== $step && $onboardingStep > $step,
                        'border-hairline bg-subtle text-muted' => $onboardingStep < $step,
                    ])
                    data-test="onboarding-step-{{ $step }}"
                >
                    <span>{{ str_pad((string) $step, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="hidden sm:inline">{{ $label }}</span>
                </button>
            @endforeach
        </div>
    </div>

    @error('onboarding')
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">{{ $message }}</div>
    @enderror

    <div class="bg-paper border border-hairline rounded-2xl shadow-card overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-hairline bg-subtle/80">
            <h2 class="text-base font-semibold tracking-tight text-ink">
                {{ $stepLabels[$onboardingStep] ?? '' }}
            </h2>
            <p class="mt-1 text-sm text-muted leading-relaxed">
                {{ $stepDescriptions[$onboardingStep] ?? '' }}
            </p>
        </div>

        <div class="px-5 sm:px-6 py-5 space-y-5">
            @if ($onboardingStep === 1)
                <div class="space-y-4" data-test="onboarding-identity-step">
                    <x-onboarding.field
                        :label="__('Student status')"
                        :hint="__('This decides which residence document you need to upload.')"
                        :error="$errors->first('student_status')"
                    >
                        <select wire:model.live="student_status" data-test="student-status" @class([$selectClass, 'border-red-500' => $errors->has('student_status')])>
                            <option value="">{{ __('Select status') }}</option>
                            <option value="cypriot">{{ __('Cypriot') }}</option>
                            <option value="eu">{{ __('EU / EEA') }}</option>
                            <option value="third_country">{{ __('Third country') }}</option>
                        </select>
                    </x-onboarding.field>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-onboarding.field
                            :label="__($identityFieldLabels['passport_no'] ?? 'Passport or national ID number')"
                            :error="$errors->first('passport_no')"
                        >
                            <input
                                type="text"
                                wire:model="passport_no"
                                data-test="passport-no"
                                placeholder="AB1234567"
                                @class([$inputClass, 'border-red-500' => $errors->has('passport_no')])
                            />
                        </x-onboarding.field>

                        <x-onboarding.field
                            :label="__($identityFieldLabels['student_id'] ?? 'Student ID')"
                            :error="$errors->first('student_id')"
                        >
                            <input
                                type="text"
                                wire:model="student_id"
                                data-test="student-id"
                                placeholder="STU-2026-0001"
                                @class([$inputClass, 'border-red-500' => $errors->has('student_id')])
                            />
                        </x-onboarding.field>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <x-onboarding.field :label="__('Degree type')" :error="$errors->first('degree_type_id')">
                            <select
                                wire:model.live="degree_type_id"
                                data-test="degree-type"
                                @class([$inputClass, 'border-red-500' => $errors->has('degree_type_id')])
                            >
                                <option value="">{{ __('Select degree') }}</option>
                                @foreach ($degreeTypes as $degree)
                                    <option value="{{ $degree->id }}">{{ $degree->name }}</option>
                                @endforeach
                            </select>
                        </x-onboarding.field>

                        <x-onboarding.field :label="__('Program')" :error="$errors->first('program_id')">
                            <select
                                wire:model.live="program_id"
                                data-test="program"
                                @class([$inputClass, 'border-red-500' => $errors->has('program_id')])
                            >
                                <option value="">{{ __('Select program') }}</option>
                                @foreach ($programs as $program)
                                    <option value="{{ $program->id }}">{{ $program->name }}</option>
                                @endforeach
                            </select>
                        </x-onboarding.field>

                        <x-onboarding.field :label="__('Starting session')" :error="$errors->first('academic_session_id')">
                            <select
                                wire:model="academic_session_id"
                                data-test="academic-session"
                                @class([$inputClass, 'border-red-500' => $errors->has('academic_session_id')])
                            >
                                <option value="">{{ __('Select session') }}</option>
                                @foreach ($academicSessions as $session)
                                    <option value="{{ $session->id }}">{{ $session->name }} ({{ $session->rangeLabel() }})</option>
                                @endforeach
                            </select>
                        </x-onboarding.field>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-onboarding.field :label="__('Start year')" :error="$errors->first('start_year')">
                            <select
                                wire:model="start_year"
                                data-test="start-year"
                                @class([$inputClass, 'border-red-500' => $errors->has('start_year')])
                            >
                                <option value="">{{ __('Select year') }}</option>
                                @foreach ($startYearOptions as $year)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
                        </x-onboarding.field>

                        @if ($selectedProgram)
                            <div class="rounded-xl border border-hairline bg-subtle/50 px-3.5 py-3 text-sm text-muted">
                                <p class="font-mono text-[10px] uppercase tracking-wider">{{ __('Program length') }}</p>
                                <p class="mt-1 text-ink">
                                    {{ __('This program has :count teaching semesters; the last is thesis / no classes.', [
                                        'count' => $selectedProgram->teaching_semester_count,
                                    ]) }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <x-onboarding.field
                        :label="__($identityFieldLabels['house_address'] ?? 'House address')"
                        :error="$errors->first('house_address')"
                    >
                        <input
                            type="text"
                            wire:model="house_address"
                            data-test="house-address"
                            placeholder="Street, city, postcode"
                            @class([$inputClass, 'border-red-500' => $errors->has('house_address')])
                        />
                    </x-onboarding.field>

                    <div class="grid gap-4 @if($residenceDocumentLabel) sm:grid-cols-2 @endif">
                        <div class="rounded-xl border border-hairline bg-subtle/70 p-4 space-y-3" data-test="passport-document-upload">
                            <div>
                                <p class="font-mono text-[11px] uppercase tracking-wider text-muted">
                                    {{ __($identityFieldLabels['passport_document_path'] ?? 'Passport document') }}
                                </p>
                                <p class="mt-1 text-xs text-muted">{{ __('PDF, JPG or PNG · max 5 MB') }}</p>
                            </div>
                            <label class="flex cursor-pointer flex-col items-start gap-2 rounded-lg border border-dashed border-hairline bg-paper px-3.5 py-3 hover:border-ink transition-colors">
                                <span class="text-xs font-mono text-ink">{{ __('Choose file') }}</span>
                                <input
                                    type="file"
                                    wire:model="passport_document_upload"
                                    accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                                    class="block w-full text-xs text-muted file:mr-3 file:rounded-md file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-[11px] file:font-mono file:text-paper"
                                />
                            </label>
                            <div wire:loading wire:target="passport_document_upload" class="text-xs text-muted">{{ __('Uploading…') }}</div>
                            @error('passport_document_upload') <p class="text-xs text-red-700">{{ $message }}</p> @enderror
                            @if ($passport_document_path)
                                <p class="text-xs font-medium text-ink" data-test="passport-document-stored">{{ __('Document on file') }}</p>
                            @endif
                        </div>

                        @if ($residenceDocumentLabel)
                            <div class="rounded-xl border border-hairline bg-subtle/70 p-4 space-y-3" data-test="residence-document-upload">
                                <div>
                                    <p class="font-mono text-[11px] uppercase tracking-wider text-muted">{{ __($residenceUploadLabel) }}</p>
                                    <p class="mt-1 text-xs text-muted">{{ __('PDF, JPG or PNG · max 5 MB') }}</p>
                                </div>
                                <x-onboarding.field :label="$residenceDocumentLabel" :error="$errors->first('residence_doc_no')">
                                    <input
                                        type="text"
                                        wire:model="residence_doc_no"
                                        data-test="residence-doc-no"
                                        @class([$inputClass, 'border-red-500' => $errors->has('residence_doc_no')])
                                    />
                                </x-onboarding.field>
                                <label class="flex cursor-pointer flex-col items-start gap-2 rounded-lg border border-dashed border-hairline bg-paper px-3.5 py-3 hover:border-ink transition-colors">
                                    <span class="text-xs font-mono text-ink">{{ __('Choose file') }}</span>
                                    <input
                                        type="file"
                                        wire:model="residence_document_upload"
                                        accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                                        class="block w-full text-xs text-muted file:mr-3 file:rounded-md file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-[11px] file:font-mono file:text-paper"
                                    />
                                </label>
                                <div wire:loading wire:target="residence_document_upload" class="text-xs text-muted">{{ __('Uploading…') }}</div>
                                @error('residence_document_upload') <p class="text-xs text-red-700">{{ $message }}</p> @enderror
                                @if ($residence_document_path)
                                    <p class="text-xs font-medium text-ink" data-test="residence-document-stored">{{ __('Document on file') }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @elseif ($onboardingStep === 2)
                <div class="space-y-4" data-test="onboarding-education-step">
                    @error('educations') <p class="text-sm text-red-700">{{ $message }}</p> @enderror

                    @foreach ($educations as $index => $row)
                        <div class="space-y-4 rounded-xl border border-hairline p-4" wire:key="education-{{ $index }}">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-mono text-[11px] uppercase tracking-wider text-muted">
                                    {{ __('Education :n', ['n' => $index + 1]) }}
                                </p>
                                @if (count($educations) > 1)
                                    <button type="button" wire:click="removeEducation({{ $index }})" class="text-xs font-mono text-muted hover:text-ink underline underline-offset-2">
                                        {{ __('Remove') }}
                                    </button>
                                @endif
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <x-onboarding.field :label="__('Institution')" :error="$errors->first('educations.'.$index.'.institution')">
                                    <input type="text" wire:model="educations.{{ $index }}.institution" @class([$inputClass, 'border-red-500' => $errors->has('educations.'.$index.'.institution')]) />
                                </x-onboarding.field>
                                <x-onboarding.field :label="__('Programme / degree')">
                                    <input type="text" wire:model="educations.{{ $index }}.programme" class="{{ $inputClass }}" />
                                </x-onboarding.field>
                                <x-onboarding.field :label="__('Level')">
                                    <select wire:model="educations.{{ $index }}.level" class="{{ $selectClass }}">
                                        <option value="">{{ __('Select level') }}</option>
                                        <option value="Bachelor">{{ __('Bachelor') }}</option>
                                        <option value="Master">{{ __('Master') }}</option>
                                        <option value="PhD">{{ __('PhD') }}</option>
                                        <option value="Other">{{ __('Other') }}</option>
                                    </select>
                                </x-onboarding.field>
                                <x-onboarding.field :label="__('Field of study')">
                                    <input type="text" wire:model="educations.{{ $index }}.field_of_study" class="{{ $inputClass }}" />
                                </x-onboarding.field>
                                <x-onboarding.field :label="__('Start year')">
                                    <input type="number" wire:model="educations.{{ $index }}.start_year" class="{{ $inputClass }}" placeholder="2024" />
                                </x-onboarding.field>
                                <x-onboarding.field :label="__('End year')" :hint="__('Leave blank if current')">
                                    <input type="number" wire:model="educations.{{ $index }}.end_year" class="{{ $inputClass }}" placeholder="2026" />
                                </x-onboarding.field>
                            </div>
                            <label class="inline-flex items-center gap-2 text-sm text-ink">
                                <input type="checkbox" wire:model="educations.{{ $index }}.is_current" class="{{ $checkboxClass }}" />
                                {{ __('Currently studying here') }}
                            </label>
                        </div>
                    @endforeach

                    <button type="button" wire:click="addEducation" class="inline-flex items-center gap-2 rounded-xl border border-dashed border-hairline px-4 py-3 text-xs font-mono text-ink hover:border-ink transition-all">
                        + {{ __('Add another education') }}
                    </button>
                </div>
            @elseif ($onboardingStep === 3)
                <div class="space-y-4" data-test="onboarding-experience-step">
                    <label class="flex items-start gap-3 rounded-xl border border-hairline bg-subtle/70 p-4 cursor-pointer">
                        <input type="checkbox" wire:model.live="has_no_job_experience" data-test="has-no-job-experience" class="{{ $checkboxClass }} mt-0.5" />
                        <span>
                            <span class="block text-sm font-medium text-ink">{{ __('I have no work experience') }}</span>
                            <span class="mt-0.5 block text-xs text-muted">{{ __('Skip this step for now if you have not worked yet.') }}</span>
                        </span>
                    </label>

                    @unless ($has_no_job_experience)
                        @foreach ($experiences as $index => $row)
                            <div class="space-y-4 rounded-xl border border-hairline p-4" wire:key="experience-{{ $index }}">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Role :n', ['n' => $index + 1]) }}</p>
                                    <button type="button" wire:click="removeExperience({{ $index }})" class="text-xs font-mono text-muted hover:text-ink underline underline-offset-2">{{ __('Remove') }}</button>
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <x-onboarding.field :label="__('Employer')">
                                        <input type="text" wire:model="experiences.{{ $index }}.employer_name" class="{{ $inputClass }}" />
                                    </x-onboarding.field>
                                    <x-onboarding.field :label="__('Role title')">
                                        <input type="text" wire:model="experiences.{{ $index }}.title" class="{{ $inputClass }}" />
                                    </x-onboarding.field>
                                    <x-onboarding.field :label="__('Start date')">
                                        <input type="date" wire:model="experiences.{{ $index }}.start_date" class="{{ $inputClass }}" />
                                    </x-onboarding.field>
                                    <x-onboarding.field :label="__('End date')">
                                        <input type="date" wire:model="experiences.{{ $index }}.end_date" class="{{ $inputClass }}" />
                                    </x-onboarding.field>
                                </div>
                                <x-onboarding.field :label="__('Description (optional)')">
                                    <textarea wire:model="experiences.{{ $index }}.description" rows="3" class="{{ $inputClass }}"></textarea>
                                </x-onboarding.field>
                                <label class="inline-flex items-center gap-2 text-sm text-ink">
                                    <input type="checkbox" wire:model="experiences.{{ $index }}.is_current" class="{{ $checkboxClass }}" />
                                    {{ __('I currently work here') }}
                                </label>
                            </div>
                        @endforeach

                        @if (count($experiences) === 0)
                            <p class="text-sm text-muted">{{ __('Add a role, or tick “no work experience” above.') }}</p>
                        @endif

                        <button type="button" wire:click="addExperience" class="inline-flex items-center gap-2 rounded-xl border border-dashed border-hairline px-4 py-3 text-xs font-mono text-ink hover:border-ink transition-all">
                            + {{ __('Add experience') }}
                        </button>
                    @endunless
                </div>
            @elseif ($onboardingStep === 4)
                <div class="space-y-4" data-test="onboarding-skills-step">
                    <x-onboarding.field :label="__('Skills')" :error="$errors->first('selectedSkillIds') ?: $errors->first('selectedSkillIds.0')">
                        <x-form.select2-multiple
                            model="selectedSkillIds"
                            :value="$selectedSkillIds"
                            :placeholder="__('Search and choose skills')"
                            :options="$catalogueSkills->map(fn ($skill) => ['value' => $skill->id, 'label' => $skill->name])->values()->all()"
                        />
                    </x-onboarding.field>
                    <x-onboarding.field :label="__('Other experience')" :error="$errors->first('otherExperiences') ?: $errors->first('otherExperiences.0')">
                        <x-form.select2-multiple
                            model="otherExperiences"
                            :value="$otherExperiences"
                            :placeholder="__('Type and press Enter')"
                            :options="collect($otherExperiences)->map(fn ($name) => ['value' => $name, 'label' => $name])->values()->all()"
                            :tags="true"
                        />
                    </x-onboarding.field>
                    <p class="text-xs text-muted">{{ __('Other experience is not used for matching.') }}</p>
                    <x-onboarding.field :label="__('Preferred job categories')" :error="$errors->first('preferredSectorIds') ?: $errors->first('preferredSectorIds.0')" :hint="__('Optional. Preferences never hide a job.')">
                        <x-form.select2-multiple
                            model="preferredSectorIds"
                            :value="$preferredSectorIds"
                            :placeholder="__('Search and choose categories')"
                            :options="$catalogueSectors->map(fn ($sector) => ['value' => $sector->id, 'label' => $sector->name])->values()->all()"
                        />
                    </x-onboarding.field>
                    <x-onboarding.field :label="__('Preferred job types')" :error="$errors->first('preferredEmploymentTypes') ?: $errors->first('preferredEmploymentTypes.0')" :hint="__('Optional. They only change ranking.')">
                        <x-form.select2-multiple
                            model="preferredEmploymentTypes"
                            :value="$preferredEmploymentTypes"
                            :placeholder="__('Search and choose job types')"
                            :options="$employmentTypeOptions"
                        />
                    </x-onboarding.field>
                </div>
            @elseif ($onboardingStep === 5)
                <div class="space-y-4" data-test="onboarding-contact-step">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-onboarding.field :label="__('Phone')" :error="$errors->first('phone')">
                            <input type="text" wire:model="phone" data-test="contact-phone" @class([$inputClass, 'border-red-500' => $errors->has('phone')]) />
                        </x-onboarding.field>
                        <x-onboarding.field :label="__('Secondary / WhatsApp')" :error="$errors->first('secondary_phone')">
                            <input type="text" wire:model="secondary_phone" @class([$inputClass, 'border-red-500' => $errors->has('secondary_phone')]) />
                        </x-onboarding.field>
                        <x-onboarding.field :label="__('Emergency contact name')" :error="$errors->first('emergency_contact_name')">
                            <input type="text" wire:model="emergency_contact_name" @class([$inputClass, 'border-red-500' => $errors->has('emergency_contact_name')]) />
                        </x-onboarding.field>
                        <x-onboarding.field :label="__('Emergency contact phone')" :error="$errors->first('emergency_contact_phone')">
                            <input type="text" wire:model="emergency_contact_phone" @class([$inputClass, 'border-red-500' => $errors->has('emergency_contact_phone')]) />
                        </x-onboarding.field>
                    </div>
                    <x-onboarding.field :label="__('Preferred contact method')" :error="$errors->first('preferred_contact_method')">
                        <select wire:model="preferred_contact_method" @class([$selectClass, 'border-red-500' => $errors->has('preferred_contact_method')])>
                            <option value="">{{ __('Select method') }}</option>
                            <option value="email">{{ __('Email') }}</option>
                            <option value="phone">{{ __('Phone') }}</option>
                            <option value="whatsapp">{{ __('WhatsApp') }}</option>
                        </select>
                    </x-onboarding.field>
                </div>
            @else
                <div class="space-y-5" data-test="onboarding-review-step">
                    <p class="text-sm text-muted leading-relaxed">
                        {{ __('Submit when everything looks right. Your documents stay under institute review before you can apply for jobs.') }}
                    </p>

                    <div class="space-y-3" data-test="identity-review-summary">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-sm font-semibold text-ink">{{ __('Identity') }}</h3>
                            <button type="button" wire:click="goToStep(1)" class="text-xs font-mono underline underline-offset-2 text-muted hover:text-ink" data-test="edit-identity">
                                {{ __('Edit') }}
                            </button>
                        </div>
                        @if (count($identityReview) > 0)
                            <dl class="divide-y divide-hairline rounded-xl border border-hairline overflow-hidden">
                                @foreach ($identityReview as $item)
                                    <div class="flex flex-col gap-0.5 bg-paper px-4 py-3 sm:flex-row sm:items-baseline sm:justify-between sm:gap-6">
                                        <dt class="text-xs font-mono uppercase tracking-wider text-muted">{{ $item['label'] }}</dt>
                                        <dd class="text-sm text-ink sm:text-right" data-test="review-{{ $item['attribute'] }}">
                                            {{ $item['value'] ?? __('Not provided') }}
                                        </dd>
                                    </div>
                                @endforeach
                            </dl>
                        @else
                            <p class="text-sm text-muted">{{ __('No identity details saved yet.') }}</p>
                        @endif
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ([
                            2 => [__('Education'), count($educations).' '.__('entries')],
                            3 => [__('Experience'), $has_no_job_experience ? __('None declared') : count($experiences).' '.__('roles')],
                            4 => [__('Skills'), (count($selectedSkillIds) + count($otherExperiences)).' '.__('listed')],
                            5 => [__('Contact'), $phone ?: __('Not saved')],
                        ] as $step => [$title, $meta])
                            <button
                                type="button"
                                wire:click="goToStep({{ $step }})"
                                class="rounded-xl border border-hairline bg-paper px-4 py-3 text-left hover:border-ink transition-all"
                            >
                                <span class="block text-sm font-medium text-ink">{{ $title }}</span>
                                <span class="mt-1 block text-xs text-muted">{{ $meta }} · {{ __('Edit') }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-hairline bg-subtle/50 px-5 sm:px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap gap-2">
                @if ($onboardingStep > 1)
                    <button
                        type="button"
                        wire:click="previousStep"
                        class="inline-flex items-center justify-center rounded-lg border border-hairline bg-paper px-4 py-2.5 text-xs font-mono text-ink shadow-soft hover:border-ink transition-all"
                    >
                        ← {{ __('Back') }}
                    </button>
                @endif
                <button
                    type="button"
                    wire:click="saveDraft"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center justify-center rounded-lg border border-hairline bg-paper px-4 py-2.5 text-xs font-mono text-muted hover:text-ink hover:border-ink transition-all disabled:opacity-60"
                    data-test="save-onboarding-draft"
                >
                    <span wire:loading.remove wire:target="saveDraft">{{ __('Save draft') }}</span>
                    <span wire:loading wire:target="saveDraft">{{ __('Saving…') }}</span>
                </button>
            </div>

            <div class="flex flex-wrap gap-2 sm:justify-end">
                @php
                    $primary = 'inline-flex items-center justify-center rounded-lg bg-ink px-5 py-2.5 text-xs font-mono text-paper shadow-soft hover:bg-neutral-800 transition-all disabled:opacity-60';
                @endphp
                @if ($onboardingStep === 1)
                    <button type="button" wire:click="saveIdentity" wire:loading.attr="disabled" class="{{ $primary }}" data-test="save-identity">
                        <span wire:loading.remove wire:target="saveIdentity">{{ __('Continue') }} →</span>
                        <span wire:loading wire:target="saveIdentity">{{ __('Saving…') }}</span>
                    </button>
                @elseif ($onboardingStep === 2)
                    <button type="button" wire:click="saveEducations" wire:loading.attr="disabled" class="{{ $primary }}" data-test="save-educations">
                        <span wire:loading.remove wire:target="saveEducations">{{ __('Continue') }} →</span>
                        <span wire:loading wire:target="saveEducations">{{ __('Saving…') }}</span>
                    </button>
                @elseif ($onboardingStep === 3)
                    <button type="button" wire:click="saveExperience" wire:loading.attr="disabled" class="{{ $primary }}" data-test="save-experience">
                        <span wire:loading.remove wire:target="saveExperience">{{ __('Continue') }} →</span>
                        <span wire:loading wire:target="saveExperience">{{ __('Saving…') }}</span>
                    </button>
                @elseif ($onboardingStep === 4)
                    <button type="button" wire:click="saveSkills" wire:loading.attr="disabled" class="{{ $primary }}" data-test="save-skills">
                        <span wire:loading.remove wire:target="saveSkills">{{ __('Continue') }} →</span>
                        <span wire:loading wire:target="saveSkills">{{ __('Saving…') }}</span>
                    </button>
                @elseif ($onboardingStep === 5)
                    <button type="button" wire:click="saveContact" wire:loading.attr="disabled" class="{{ $primary }}" data-test="save-contact">
                        <span wire:loading.remove wire:target="saveContact">{{ __('Continue') }} →</span>
                        <span wire:loading wire:target="saveContact">{{ __('Saving…') }}</span>
                    </button>
                @else
                    <button type="button" wire:click="submitProfile" wire:loading.attr="disabled" class="{{ $primary }}" data-test="submit-onboarding">
                        <span wire:loading.remove wire:target="submitProfile">{{ __('Submit profile') }}</span>
                        <span wire:loading wire:target="submitProfile">{{ __('Submitting…') }}</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
