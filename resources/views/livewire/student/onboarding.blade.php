<div class="mx-auto max-w-3xl space-y-6 p-6">
    <div>
        <flux:heading size="lg">{{ __('Complete your student profile') }}</flux:heading>
        <flux:text class="mt-2 text-muted">
            {{ __('Save a draft at any time and return later. You must submit your profile before using the student portal.') }}
        </flux:text>
    </div>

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
    @else
        <flux:card>
            <flux:text>
                {{ __('Step :step — additional wizard steps will expand in later tasks.', ['step' => $onboardingStep]) }}
            </flux:text>
        </flux:card>
    @endif

    @if (count($identityReview) > 0)
        <flux:card class="space-y-3" data-test="identity-review-summary">
            <flux:heading size="sm">{{ __('Identity review') }}</flux:heading>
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