<?php

namespace App\Livewire\Student;

use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Onboarding extends Component
{
    public int $onboardingStep = 1;

    /** @var list<array<string, mixed>> */
    public array $educations = [];

    public function mount(): void
    {
        $profile = $this->profile();

        if ($profile !== null) {
            $this->onboardingStep = $profile->onboarding_step;
            $this->educations = $profile->educations()
                ->orderBy('id')
                ->get()
                ->map(fn ($education) => [
                    'id' => $education->id,
                    'institution' => $education->institution,
                    'programme' => $education->programme,
                    'level' => $education->level,
                    'field_of_study' => $education->field_of_study,
                    'start_year' => $education->start_year,
                    'end_year' => $education->end_year,
                    'is_current' => $education->is_current,
                    'is_current_nup_enrolment' => $education->is_current_nup_enrolment,
                ])
                ->values()
                ->all();
        }
    }

    public function saveEducations(): void
    {
        $this->validate([
            'educations' => ['required', 'array', 'min:1'],
            'educations.*.institution' => ['required', 'string', 'max:255'],
            'educations.*.programme' => ['nullable', 'string', 'max:255'],
            'educations.*.level' => ['nullable', 'string', 'max:255'],
            'educations.*.field_of_study' => ['nullable', 'string', 'max:255'],
            'educations.*.start_year' => ['nullable', 'integer', 'min:1950', 'max:2100'],
            'educations.*.end_year' => ['nullable', 'integer', 'min:1950', 'max:2100'],
            'educations.*.is_current' => ['boolean'],
            'educations.*.is_current_nup_enrolment' => ['boolean'],
        ]);

        $currentNupCount = collect($this->educations)
            ->filter(fn (array $row) => ! empty($row['is_current_nup_enrolment']))
            ->count();

        if ($currentNupCount !== 1) {
            throw ValidationException::withMessages([
                'educations' => [__('Exactly one education must be marked as your current NUP enrolment.')],
            ]);
        }

        $profile = $this->profile() ?? $this->createProfile();

        DB::transaction(function () use ($profile): void {
            $profile->educations()->delete();

            foreach ($this->educations as $row) {
                $profile->educations()->create([
                    'institution' => $row['institution'],
                    'programme' => $row['programme'] ?? null,
                    'level' => $row['level'] ?? null,
                    'field_of_study' => $row['field_of_study'] ?? null,
                    'start_year' => $row['start_year'] ?? null,
                    'end_year' => $row['end_year'] ?? null,
                    'is_current' => ! empty($row['is_current']),
                    'is_current_nup_enrolment' => ! empty($row['is_current_nup_enrolment']),
                ]);
            }

            $profile->update(['onboarding_step' => max($profile->onboarding_step, 3)]);
        });

        $this->onboardingStep = max($this->onboardingStep, 3);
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

    /**
     * @param  array{passport_no?: ?string, residence_doc_no?: ?string}  $identifiers
     */
    protected function validateUniqueIdentifiers(array $identifiers): void
    {
        $profile = $this->profile();

        $errors = StudentProfile::identifierUniquenessErrors(
            $identifiers['passport_no'] ?? null,
            $identifiers['residence_doc_no'] ?? null,
            $profile?->id,
        );

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    public function render()
    {
        return view('livewire.student.onboarding')
            ->layout('layouts.auth', [
                'title' => __('Student onboarding'),
            ]);
    }
}
