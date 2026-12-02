<?php

namespace App\Livewire\Student;

use App\Enums\StudentStatus;
use App\Models\StudentProfile;
use App\Services\Student\StudentDocumentRequirements;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Onboarding extends Component
{
    public int $onboardingStep = 1;

    /** @var list<array<string, mixed>> */
    public array $educations = [];

    public ?string $student_status = null;

    public ?string $passport_no = null;

    public ?string $residence_doc_no = null;

    public ?string $student_id = null;

    public ?string $house_address = null;

    public ?string $passport_document_path = null;

    public ?string $residence_document_path = null;

    public function mount(): void
    {
        $profile = $this->profile();

        if ($profile !== null) {
            $this->onboardingStep = $profile->onboarding_step;
            $this->student_status = $profile->student_status?->value;
            $this->passport_no = $profile->passport_no;
            $this->residence_doc_no = $profile->residence_doc_no;
            $this->student_id = $profile->student_id;
            $this->house_address = $profile->house_address;
            $this->passport_document_path = $profile->passport_document_path;
            $this->residence_document_path = $profile->residence_document_path;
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

    public function saveIdentity(StudentDocumentRequirements $requirements): void
    {
        $status = $this->student_status !== null
            ? StudentStatus::tryFrom($this->student_status)
            : null;

        $this->validate($requirements->identityValidationRules($status));

        $this->validateUniqueIdentifiers([
            'passport_no' => $this->passport_no,
            'residence_doc_no' => $status !== null && $requirements->requiresResidenceDocument($status)
                ? $this->residence_doc_no
                : null,
        ]);

        $profile = $this->profile() ?? $this->createProfile();

        $attributes = [
            'student_status' => $status,
            'passport_no' => $this->passport_no,
            'student_id' => $this->student_id,
            'house_address' => $this->house_address,
            'passport_document_path' => $this->passport_document_path,
            'onboarding_step' => max($profile->onboarding_step, 2),
        ];

        if ($status !== null && $requirements->requiresResidenceDocument($status)) {
            $attributes['residence_doc_no'] = $this->residence_doc_no;
            $attributes['residence_document_path'] = $this->residence_document_path;
            $attributes['residence_doc_type'] = $requirements->residenceDocumentType($status);
        } else {
            $attributes['residence_doc_no'] = null;
            $attributes['residence_document_path'] = null;
            $attributes['residence_doc_type'] = null;
        }

        $profile->update($attributes);

        $this->onboardingStep = max($this->onboardingStep, 2);
    }

    /**
     * @return list<array{label: string, attribute: string, value: ?string}>
     */
    public function identityReviewSummary(StudentDocumentRequirements $requirements): array
    {
        $profile = $this->profile();

        if ($profile === null) {
            return [];
        }

        return $requirements->reviewSummary($profile);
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

    public function render(StudentDocumentRequirements $requirements)
    {
        $profile = $this->profile();

        return view('livewire.student.onboarding', [
            'identityReview' => $profile !== null ? $requirements->reviewSummary($profile) : [],
            'identityFieldLabels' => $requirements->identityFieldLabels(),
            'residenceDocumentLabel' => $this->student_status !== null
                ? $requirements->residenceDocumentLabel(StudentStatus::tryFrom($this->student_status))
                : null,
            'residenceUploadLabel' => $requirements->residenceUploadLabel(),
        ])
            ->layout('layouts.auth', [
                'title' => __('Student onboarding'),
            ]);
    }
}
