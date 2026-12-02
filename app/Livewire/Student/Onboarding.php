<?php

namespace App\Livewire\Student;

use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Onboarding extends Component
{
    public int $onboardingStep = 1;

    public function mount(): void
    {
        $profile = $this->profile();

        if ($profile !== null) {
            $this->onboardingStep = $profile->onboarding_step;
        }
    }

    public function saveDraft(): void
    {
        $profile = $this->profile() ?? $this->createProfile();

        $profile->update([
            'onboarding_step' => $this->onboardingStep,
        ]);

        $this->dispatch('portal-toast', message: __('Draft saved.'));
    }

    protected function profile(): ?StudentProfile
    {
        return Auth::user()?->studentProfile;
    }

    protected function createProfile(): StudentProfile
    {
        return StudentProfile::query()->create([
            'user_id' => Auth::id(),
            'onboarding_step' => $this->onboardingStep,
        ]);
    }

    public function render()
    {
        return view('livewire.student.onboarding')
            ->layout('layouts.auth', [
                'title' => __('Student onboarding'),
            ]);
    }
}
