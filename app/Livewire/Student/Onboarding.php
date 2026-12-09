<?php

namespace App\Livewire\Student;

use App\Enums\StudentStatus;
use App\Models\StudentProfile;
use App\Services\Student\StudentDocumentRequirements;
use App\Services\Student\StudentDocumentStorage;
use App\Services\Student\StudentOnboardingCompletion;
use App\Support\Auth\UniversityEmailGate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class Onboarding extends Component
{
    use WithFileUploads;

    public int $onboardingStep = 1;

    /** @var list<array<string, mixed>> */
    public array $educations = [];

    /** @var list<array<string, mixed>> */
    public array $experiences = [];

    /** @var list<array<string, mixed>> */
    public array $skills = [];

    public ?string $student_status = null;

    public ?string $passport_no = null;

    public ?string $residence_doc_no = null;

    public ?string $student_id = null;

    public ?string $house_address = null;

    public ?string $passport_document_path = null;

    public ?string $residence_document_path = null;

    public ?TemporaryUploadedFile $passport_document_upload = null;

    public ?TemporaryUploadedFile $residence_document_upload = null;

    public bool $has_no_job_experience = false;

    public ?string $phone = null;

    public ?string $secondary_phone = null;

    public ?string $emergency_contact_name = null;

    public ?string $emergency_contact_phone = null;

    public ?string $preferred_contact_method = null;

    public function mount(): void
    {
        $profile = $this->profile();

        if ($profile !== null) {
            $this->hydrateFromProfile($profile);
        }

        $this->ensureStepCollections();
    }

    public function updatedStudentStatus(): void
    {
        $this->clearResidenceFieldsWhenNotRequired();
    }

    public function goToStep(int $step): void
    {
        $this->onboardingStep = max(1, min(6, $step));
        $this->ensureStepCollections();
    }

    public function previousStep(): void
    {
        $this->goToStep($this->onboardingStep - 1);
    }

    public function saveIdentity(
        StudentDocumentRequirements $requirements,
        StudentDocumentStorage $storage,
    ): void {
        $this->clearResidenceFieldsWhenNotRequired();

        $status = $this->student_status !== null
            ? StudentStatus::tryFrom($this->student_status)
            : null;

        $rules = $requirements->identityValidationRules($status);
        $rules['passport_document_upload'] = [
            Rule::requiredIf(fn (): bool => $this->passport_document_path === null || $this->passport_document_path === ''),
            'nullable',
        ];

        if ($status !== null && $requirements->requiresResidenceDocument($status)) {
            $rules['residence_document_upload'] = [
                Rule::requiredIf(fn (): bool => $this->residence_document_path === null || $this->residence_document_path === ''),
                'nullable',
            ];
        } else {
            $rules['residence_document_upload'] = ['nullable', 'prohibited'];
        }

        $this->validate($rules);

        $this->validateUniqueIdentifiers([
            'passport_no' => $this->passport_no,
            'residence_doc_no' => $status !== null && $requirements->requiresResidenceDocument($status)
                ? $this->residence_doc_no
                : null,
        ]);

        $this->validateUniqueStudentId();

        $profile = $this->profile() ?? $this->createProfile();

        $this->sanitizeDocumentPaths($profile, $storage);
        $this->promotePendingUploads($profile, $storage);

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
            $this->persistEducations($profile);
            $profile->update(['onboarding_step' => max($profile->onboarding_step, 3)]);
        });

        $this->onboardingStep = max($this->onboardingStep, 3);
    }

    public function saveExperience(): void
    {
        if ($this->has_no_job_experience) {
            $this->validate(['has_no_job_experience' => ['boolean']]);
        } else {
            $this->validate([
                'experiences' => ['required', 'array', 'min:1'],
                'experiences.*.employer_name' => ['required', 'string', 'max:255'],
                'experiences.*.title' => ['required', 'string', 'max:255'],
                'experiences.*.start_date' => ['nullable', 'date'],
                'experiences.*.end_date' => ['nullable', 'date'],
                'experiences.*.is_current' => ['boolean'],
                'experiences.*.description' => ['nullable', 'string', 'max:2000'],
            ]);
        }

        $profile = $this->profile() ?? $this->createProfile();

        DB::transaction(function () use ($profile): void {
            $profile->update(['has_no_job_experience' => $this->has_no_job_experience]);

            $profile->experiences()->delete();

            if (! $this->has_no_job_experience) {
                foreach ($this->experiences as $row) {
                    $profile->experiences()->create([
                        'employer_name' => $row['employer_name'],
                        'title' => $row['title'],
                        'start_date' => $row['start_date'] ?? null,
                        'end_date' => $row['end_date'] ?? null,
                        'is_current' => ! empty($row['is_current']),
                        'description' => $row['description'] ?? null,
                    ]);
                }
            }

            $profile->update(['onboarding_step' => max($profile->onboarding_step, 4)]);
        });

        $this->onboardingStep = max($this->onboardingStep, 4);
    }

    public function saveSkills(): void
    {
        $this->validate([
            'skills' => ['required', 'array', 'min:1'],
            'skills.*.name' => ['required', 'string', 'max:255'],
            'skills.*.type' => ['required', Rule::in(['skill', 'other_experience'])],
        ]);

        $profile = $this->profile() ?? $this->createProfile();

        DB::transaction(function () use ($profile): void {
            $profile->skills()->delete();

            foreach ($this->skills as $row) {
                $profile->skills()->create([
                    'name' => $row['name'],
                    'type' => $row['type'],
                    'skill_id' => $row['skill_id'] ?? null,
                ]);
            }

            $profile->update(['onboarding_step' => max($profile->onboarding_step, 5)]);
        });

        $this->onboardingStep = max($this->onboardingStep, 5);
    }

    public function saveContact(): void
    {
        $this->validate([
            'phone' => ['required', 'string', 'max:32'],
            'secondary_phone' => ['required', 'string', 'max:32'],
            'emergency_contact_name' => ['required', 'string', 'max:255'],
            'emergency_contact_phone' => ['required', 'string', 'max:32'],
            'preferred_contact_method' => ['required', Rule::in(['email', 'phone', 'whatsapp'])],
        ]);

        $profile = $this->profile() ?? $this->createProfile();

        $profile->update([
            'phone' => $this->phone,
            'secondary_phone' => $this->secondary_phone,
            'emergency_contact_name' => $this->emergency_contact_name,
            'emergency_contact_phone' => $this->emergency_contact_phone,
            'preferred_contact_method' => $this->preferred_contact_method,
            'onboarding_step' => max($profile->onboarding_step, 6),
        ]);

        $this->onboardingStep = max($this->onboardingStep, 6);
    }

    public function submitProfile(
        StudentOnboardingCompletion $completion,
        StudentDocumentRequirements $requirements,
        StudentDocumentStorage $storage,
    ): void {
        if ($this->profile()?->isComplete()) {
            $this->redirect(route('student.overview'), navigate: true);

            return;
        }

        $this->saveIdentity($requirements, $storage);
        $this->saveEducations();
        $this->saveExperience();
        $this->saveSkills();
        $this->saveContact();

        $profile = $this->profile()?->fresh(['educations', 'experiences', 'skills']);

        if ($profile === null) {
            throw ValidationException::withMessages([
                'onboarding' => [__('Unable to submit your profile. Please try again.')],
            ]);
        }

        $missing = $completion->missingCompletionMessages($profile);

        if ($missing !== []) {
            throw ValidationException::withMessages([
                'onboarding' => $missing,
            ]);
        }

        $completion->markSubmitted($profile);

        $this->redirect(route('student.overview'), navigate: true);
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

    public function saveDraft(StudentDocumentStorage $storage): void
    {
        $this->clearResidenceFieldsWhenNotRequired();

        $profile = $this->profile() ?? $this->createProfile();

        $this->sanitizeDocumentPaths($profile, $storage);
        $this->promotePendingUploads($profile, $storage);

        $status = $this->student_status !== null
            ? StudentStatus::tryFrom($this->student_status)
            : null;

        $attributes = [
            'onboarding_step' => $this->onboardingStep,
            'student_status' => $status,
            'passport_no' => $this->passport_no,
            'student_id' => $this->student_id,
            'house_address' => $this->house_address,
            'passport_document_path' => $this->passport_document_path,
            'has_no_job_experience' => $this->has_no_job_experience,
            'phone' => $this->phone,
            'secondary_phone' => $this->secondary_phone,
            'emergency_contact_name' => $this->emergency_contact_name,
            'emergency_contact_phone' => $this->emergency_contact_phone,
            'preferred_contact_method' => $this->preferred_contact_method,
        ];

        $requirements = app(StudentDocumentRequirements::class);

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

        DB::transaction(function () use ($profile): void {
            $this->persistEducations($profile, requireInstitution: false);
            $this->persistExperiences($profile);
            $this->persistSkills($profile);
        });

        $this->dispatch('portal-toast', message: __('Draft saved.'));
    }

    public function addEducation(): void
    {
        $this->educations[] = $this->blankEducation();
    }

    public function removeEducation(int $index): void
    {
        unset($this->educations[$index]);
        $this->educations = array_values($this->educations);

        if ($this->educations === []) {
            $this->educations[] = $this->blankEducation();
        }
    }

    public function addExperience(): void
    {
        $this->experiences[] = $this->blankExperience();
    }

    public function removeExperience(int $index): void
    {
        unset($this->experiences[$index]);
        $this->experiences = array_values($this->experiences);
    }

    public function addSkill(): void
    {
        $this->skills[] = $this->blankSkill();
    }

    public function removeSkill(int $index): void
    {
        unset($this->skills[$index]);
        $this->skills = array_values($this->skills);

        if ($this->skills === []) {
            $this->skills[] = $this->blankSkill();
        }
    }

    /**
     * @return array{institution: string, programme: string, level: string, field_of_study: string, start_year: string, end_year: string, is_current: bool, is_current_nup_enrolment: bool}
     */
    protected function blankEducation(): array
    {
        return [
            'institution' => '',
            'programme' => '',
            'level' => '',
            'field_of_study' => '',
            'start_year' => '',
            'end_year' => '',
            'is_current' => false,
            'is_current_nup_enrolment' => false,
        ];
    }

    /**
     * @return array{employer_name: string, title: string, start_date: string, end_date: string, is_current: bool, description: string}
     */
    protected function blankExperience(): array
    {
        return [
            'employer_name' => '',
            'title' => '',
            'start_date' => '',
            'end_date' => '',
            'is_current' => false,
            'description' => '',
        ];
    }

    /**
     * @return array{name: string, type: string, skill_id: null}
     */
    protected function blankSkill(): array
    {
        return [
            'name' => '',
            'type' => 'skill',
            'skill_id' => null,
        ];
    }

    protected function ensureStepCollections(): void
    {
        if ($this->educations === []) {
            $this->educations[] = $this->blankEducation();
        }

        if ($this->skills === []) {
            $this->skills[] = $this->blankSkill();
        }
    }

    protected function hydrateFromProfile(StudentProfile $profile): void
    {
        $this->onboardingStep = $profile->onboarding_step;
        $this->student_status = $profile->student_status?->value;
        $this->passport_no = $profile->passport_no;
        $this->residence_doc_no = $profile->residence_doc_no;
        $this->student_id = $profile->student_id;
        $this->house_address = $profile->house_address;
        $this->passport_document_path = $profile->passport_document_path;
        $this->residence_document_path = $profile->residence_document_path;
        $this->has_no_job_experience = (bool) $profile->has_no_job_experience;
        $this->phone = $profile->phone;
        $this->secondary_phone = $profile->secondary_phone;
        $this->emergency_contact_name = $profile->emergency_contact_name;
        $this->emergency_contact_phone = $profile->emergency_contact_phone;
        $this->preferred_contact_method = $profile->preferred_contact_method;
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
        $this->experiences = $profile->experiences()
            ->orderBy('id')
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'employer_name' => $row->employer_name,
                'title' => $row->title,
                'start_date' => $row->start_date?->format('Y-m-d'),
                'end_date' => $row->end_date?->format('Y-m-d'),
                'is_current' => $row->is_current,
                'description' => $row->description,
            ])
            ->values()
            ->all();
        $this->skills = $profile->skills()
            ->orderBy('id')
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'name' => $row->name,
                'type' => $row->type,
                'skill_id' => $row->skill_id,
            ])
            ->values()
            ->all();
    }

    protected function promotePendingUploads(StudentProfile $profile, StudentDocumentStorage $storage): void
    {
        if ($this->passport_document_upload !== null) {
            $this->passport_document_path = $storage->storePassport(
                $profile,
                $this->passport_document_upload,
                $this->passport_document_path,
            );
            $this->passport_document_upload = null;
        }

        if ($this->residence_document_upload !== null) {
            $this->residence_document_path = $storage->storeResidence(
                $profile,
                $this->residence_document_upload,
                $this->residence_document_path,
            );
            $this->residence_document_upload = null;
        }
    }

    protected function sanitizeDocumentPaths(StudentProfile $profile, StudentDocumentStorage $storage): void
    {
        $userId = $profile->user_id;

        $this->passport_document_path = $storage->resolveExistingPath(
            $userId,
            $this->passport_document_path,
            $profile->passport_document_path,
        );

        $this->residence_document_path = $storage->resolveExistingPath(
            $userId,
            $this->residence_document_path,
            $profile->residence_document_path,
        );
    }

    protected function clearResidenceFieldsWhenNotRequired(): void
    {
        $status = $this->student_status !== null
            ? StudentStatus::tryFrom($this->student_status)
            : null;

        if ($status === null) {
            return;
        }

        $requirements = app(StudentDocumentRequirements::class);

        if (! $requirements->requiresResidenceDocument($status)) {
            $this->residence_doc_no = null;
            $this->residence_document_path = null;
            $this->residence_document_upload = null;
        }
    }

    protected function persistEducations(StudentProfile $profile, bool $requireInstitution = true): void
    {
        $profile->educations()->delete();

        foreach ($this->educations as $row) {
            $institution = trim((string) ($row['institution'] ?? ''));

            if ($requireInstitution && $institution === '') {
                continue;
            }

            if (! $requireInstitution && $institution === '') {
                continue;
            }

            $profile->educations()->create([
                'institution' => $institution,
                'programme' => $row['programme'] ?? null,
                'level' => $row['level'] ?? null,
                'field_of_study' => $row['field_of_study'] ?? null,
                'start_year' => $row['start_year'] ?? null,
                'end_year' => $row['end_year'] ?? null,
                'is_current' => ! empty($row['is_current']),
                'is_current_nup_enrolment' => ! empty($row['is_current_nup_enrolment']),
            ]);
        }
    }

    protected function persistExperiences(StudentProfile $profile): void
    {
        if ($this->has_no_job_experience) {
            $profile->experiences()->delete();

            return;
        }

        $profile->experiences()->delete();

        foreach ($this->experiences as $row) {
            $employer = trim((string) ($row['employer_name'] ?? ''));

            if ($employer === '') {
                continue;
            }

            $profile->experiences()->create([
                'employer_name' => $employer,
                'title' => $row['title'] ?? '',
                'start_date' => $row['start_date'] ?? null,
                'end_date' => $row['end_date'] ?? null,
                'is_current' => ! empty($row['is_current']),
                'description' => $row['description'] ?? null,
            ]);
        }
    }

    protected function persistSkills(StudentProfile $profile): void
    {
        $profile->skills()->delete();

        foreach ($this->skills as $row) {
            $name = trim((string) ($row['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            $profile->skills()->create([
                'name' => $name,
                'type' => $row['type'] ?? 'skill',
                'skill_id' => $row['skill_id'] ?? null,
            ]);
        }
    }

    protected function profile(): ?StudentProfile
    {
        return Auth::user()?->studentProfile;
    }

    protected function createProfile(): StudentProfile
    {
        $evaluation = app(UniversityEmailGate::class)
            ->evaluate((string) Auth::user()?->email);

        $profile = StudentProfile::query()->create([
            'user_id' => Auth::id(),
            'institution_id' => $evaluation->institutionId,
            'onboarding_step' => $this->onboardingStep,
        ]);

        Auth::user()?->unsetRelation('studentProfile');

        return $profile;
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

    protected function validateUniqueStudentId(): void
    {
        $profile = $this->profile();

        $errors = StudentProfile::studentIdUniquenessErrors(
            $this->student_id,
            $profile?->id,
        );

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    public function render(StudentDocumentRequirements $requirements)
    {
        $profile = $this->profile();

        $stepLabels = [
            1 => __('Identity'),
            2 => __('Education'),
            3 => __('Experience'),
            4 => __('Skills'),
            5 => __('Contact'),
            6 => __('Review'),
        ];

        $stepDescriptions = [
            1 => __('Confirm your status and upload required identity documents.'),
            2 => __('Add your studies and mark your current NUP enrolment.'),
            3 => __('Share past roles, or confirm you have no work experience yet.'),
            4 => __('List skills employers can match against.'),
            5 => __('How we and employers can reach you.'),
            6 => __('Check everything once, then submit for document review.'),
        ];

        return view('livewire.student.onboarding', [
            'identityReview' => $profile !== null ? $requirements->reviewSummary($profile) : [],
            'identityFieldLabels' => $requirements->identityFieldLabels(),
            'residenceDocumentLabel' => $this->student_status !== null
                ? $requirements->residenceDocumentLabel(StudentStatus::tryFrom($this->student_status))
                : null,
            'residenceUploadLabel' => $requirements->residenceUploadLabel(),
            'stepLabels' => $stepLabels,
            'stepDescriptions' => $stepDescriptions,
            'progressPercent' => (int) round(($this->onboardingStep / 6) * 100),
        ])
            ->layout('layouts.onboarding', [
                'title' => __('Student onboarding'),
            ]);
    }
}
