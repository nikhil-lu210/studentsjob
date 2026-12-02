<div class="mx-auto max-w-3xl space-y-6 p-6">
    <div>
        <flux:heading size="lg">{{ __('Complete your student profile') }}</flux:heading>
        <flux:text class="mt-2 text-muted">
            {{ __('Save a draft at any time and return later. You must submit your profile before using the student portal.') }}
        </flux:text>
    </div>

    <flux:card>
        <flux:text>
            {{ __('Step :step — wizard content will expand in later tasks.', ['step' => $onboardingStep]) }}
        </flux:text>

        <div class="mt-4 flex gap-3">
            <flux:button type="button" wire:click="saveDraft" data-test="save-onboarding-draft">
                {{ __('Save draft') }}
            </flux:button>
        </div>
    </flux:card>
</div>