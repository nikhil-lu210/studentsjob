<div class="mx-auto max-w-3xl space-y-6 p-6">
    <div>
        <flux:heading size="lg">{{ __('Complete your student profile') }}</flux:heading>
        <flux:text class="mt-2 text-muted">
            {{ __('Save your draft at any time and return later. You must submit your profile before using the student portal.') }}
        </flux:text>
    </div>

    <flux:card class="space-y-2" data-test="onboarding-step-nav">
        <div class="flex flex-wrap gap-2">
            @foreach ($stepLabels as $step => $label)
                <button
                    type="button"
                    wire:click="goToStep({{ $step }})"
                    @class([
                        'rounded-lg border px-3 py-1.5 text-xs font-mono transition-colors',
                        'border-ink bg-ink text-paper' => $onboardingStep === $step,
                        'border-hairline text-muted hover:border-ink' => $onboardingStep !== $step,
                    ])
                    data-test="onboarding-step-{{ $step }}"
                >
                    {{ $step }}. {{ $label }}
                </button>
            @endforeach
        </div>
    </flux:card>

    @if ($onboardingStep === 1)
        <flux:card class="space-y-4" data-test="onboarding-identity-step">
            <flux:select wire:model.live="student_status" data-test="student-status">
                <flux:select.option value="">{{ __('Select status') }}</flux:select.option>
                <flux:select.option value="cypriot">{{ __('Cypriot') }}</flux:select.option>
                <flux:select.option value="eu">{{ __('EU / EEA') }}</flux:select.option>
                <flux:select.option value="third_country">{{ __('Third country') }}</flux:select.option>
            </flux:select>

            <flux:input
                wire:model="passport_no"
                :label="__($identityFieldLabels['passport_no'] ?? 'Passport or national ID number')"
                data-test="passport-no"
            />
            <flux:input
                wire:model="student_id"
                :label="__($identityFieldLabels['student_id'] ?? 'Student ID')"
                data-test="student-id"
            />
            <flux:input
                wire:model="house_address"
                :label="__($identityFieldLabels['house_address'] ?? 'House address')"
                data-test="house-address"
            />
            <flux:field class="space-y-1" data-test="passport-document-upload">
                <flux:label>{{ __($identityFieldLabels['passport_document_path'] ?? 'Passport document') }}</flux:label>
                <input
                    type="file"
                    wire:model="passport_document_upload"
                    accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                    class="block w-full text-sm"
                />
            </flux:field>
            @if ($passport_document_path)
                <flux:text class="text-sm text-muted" data-test="passport-document-stored">
                    {{ __('Passport document on file.') }}
                </flux:text>
            @endif

            @if ($residenceDocumentLabel)
                <flux:input wire:model="residence_doc_no" :label="$residenceDocumentLabel" data-test="residence-doc-no" />
                <flux:field class="space-y-1" data-test="residence-document-upload">
                    <flux:label>{{ __($residenceUploadLabel) }}</flux:label>
                    <input
                        type="file"
                        wire:model="residence_document_upload"
                        accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                        class="block w-full text-sm"
                    />
                </flux:field>
                @if ($residence_document_path)
                    <flux:text class="text-sm text-muted" data-test="residence-document-stored">
                        {{ __('Residence document on file.') }}
                    </flux:text>
                @endif
            @endif

            <flux:button type="button" wire:click="saveIdentity" data-test="save-identity">
                {{ __('Save identity') }}
            </flux:button>
        </flux:card>
    @elseif ($onboardingStep === 2)
        <flux:card class="space-y-4" data-test="onboarding-education-step">
            @forelse ($educations as $index => $row)
                <div class="space-y-3 rounded-lg border border-hairline p-4" wire:key="education-{{ $index }}">
                    <flux:input wire:model="educations.{{ $index }}.institution" :label="__('Institution')" />
                    <flux:input wire:model="educations.{{ $index }}.programme" :label="__('Programme')" />
                    <flux:checkbox wire:model="educations.{{ $index }}.is_current_nup_enrolment">
                        {{ __('Current NUP enrolment') }}
                    </flux:checkbox>
                </div>
            @empty
                <flux:text class="text-sm text-muted">{{ __('Add at least one education entry.') }}</flux:text>
            @endforelse
            <flux:button type="button" variant="ghost" wire:click="addEducation">{{ __('Add education') }}</flux:button>
            <flux:button type="button" wire:click="saveEducations" data-test="save-educations">{{ __('Save education') }}</flux:button>
        </flux:card>
    @elseif ($onboardingStep === 3)
        <flux:card class="space-y-4" data-test="onboarding-experience-step">
            <flux:checkbox wire:model.live="has_no_job_experience" data-test="has-no-job-experience">
                {{ __('I have no work experience') }}
            </flux:checkbox>
            @unless ($has_no_job_experience)
                @forelse ($experiences as $index => $row)
                    <div class="space-y-3 rounded-lg border border-hairline p-4" wire:key="experience-{{ $index }}">
                        <flux:input wire:model="experiences.{{ $index }}.employer_name" :label="__('Employer')" />
                        <flux:input wire:model="experiences.{{ $index }}.title" :label="__('Role title')" />
                    </div>
                @empty
                    <flux:text class="text-sm text-muted">{{ __('Add a role or tick “no work experience”.') }}</flux:text>
                @endforelse
                <flux:button type="button" variant="ghost" wire:click="addExperience">{{ __('Add experience') }}</flux:button>
            @endunless
            <flux:button type="button" wire:click="saveExperience" data-test="save-experience">{{ __('Save experience') }}</flux:button>
        </flux:card>
    @elseif ($onboardingStep === 4)
        <flux:card class="space-y-4" data-test="onboarding-skills-step">
            @forelse ($skills as $index => $row)
                <div class="space-y-3 rounded-lg border border-hairline p-4" wire:key="skill-{{ $index }}">
                    <flux:input wire:model="skills.{{ $index }}.name" :label="__('Skill or experience')" />
                    <flux:select wire:model="skills.{{ $index }}.type">
                        <flux:select.option value="skill">{{ __('Skill') }}</flux:select.option>
                        <flux:select.option value="other_experience">{{ __('Other experience') }}</flux:select.option>
                    </flux:select>
                </div>
            @empty
                <flux:text class="text-sm text-muted">{{ __('Add at least one skill or other experience.') }}</flux:text>
            @endforelse
            <flux:button type="button" variant="ghost" wire:click="addSkill">{{ __('Add skill') }}</flux:button>
            <flux:button type="button" wire:click="saveSkills" data-test="save-skills">{{ __('Save skills') }}</flux:button>
        </flux:card>
    @elseif ($onboardingStep === 5)
        <flux:card class="space-y-4" data-test="onboarding-contact-step">
            <flux:input wire:model="phone" :label="__('Phone')" data-test="contact-phone" />
            <flux:input wire:model="secondary_phone" :label="__('Secondary / WhatsApp')" />
            <flux:input wire:model="emergency_contact_name" :label="__('Emergency contact name')" />
            <flux:input wire:model="emergency_contact_phone" :label="__('Emergency contact phone')" />
            <flux:select wire:model="preferred_contact_method" :label="__('Preferred contact method')">
                <flux:select.option value="email">{{ __('Email') }}</flux:select.option>
                <flux:select.option value="phone">{{ __('Phone') }}</flux:select.option>
                <flux:select.option value="whatsapp">{{ __('WhatsApp') }}</flux:select.option>
            </flux:select>
            <flux:button type="button" wire:click="saveContact" data-test="save-contact">{{ __('Save contact') }}</flux:button>
        </flux:card>
    @else
        <flux:card class="space-y-4" data-test="onboarding-review-step">
            <flux:heading size="sm">{{ __('Review your profile') }}</flux:heading>
            <flux:text class="text-sm text-muted">
                {{ __('Submit when everything is correct. Your documents will be reviewed before you can apply for jobs.') }}
            </flux:text>
            @if (count($identityReview) > 0)
                <dl class="space-y-2 text-sm">
                    @foreach ($identityReview as $item)
                        <div class="flex flex-col gap-0.5 sm:flex-row sm:gap-4">
                            <dt class="min-w-48 font-medium text-muted">{{ $item['label'] }}</dt>
                            <dd>{{ $item['value'] ?? __('Not provided') }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
            <flux:button type="button" wire:click="submitProfile" data-test="submit-onboarding">
                {{ __('Submit profile') }}
            </flux:button>
        </flux:card>
    @endif

    @if ($onboardingStep !== 1 && count($identityReview) > 0)
        <flux:card class="space-y-3" data-test="identity-review-summary">
            <div class="flex items-center justify-between gap-3">
                <flux:heading size="sm">{{ __('Identity') }}</flux:heading>
                <flux:button type="button" variant="ghost" size="sm" wire:click="goToStep(1)" data-test="edit-identity">
                    {{ __('Edit identity') }}
                </flux:button>
            </div>
            <dl class="space-y-2">
                @foreach ($identityReview as $item)
                    <div class="flex flex-col gap-0.5 sm:flex-row sm:gap-4">
                        <dt class="min-w-48 text-sm font-medium text-muted">{{ $item['label'] }}</dt>
                        <dd class="text-sm" data-test="review-{{ $item['attribute'] }}">
                            {{ $item['value'] ?? __('Not provided') }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </flux:card>
    @endif

    <flux:card>
        <div class="mt-4 flex gap-3">
            <flux:button type="button" wire:click="saveDraft" data-test="save-onboarding-draft">
                {{ __('Save draft') }}
            </flux:button>
        </div>
    </flux:card>
</div>