<?php

namespace App\Livewire\Settings;

use App\Actions\Student\SaveStudentJobPreferences;
use App\Actions\Student\SaveStudentSkills;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\StudentProfile;
use App\Services\Student\StudentDocumentStorage;
use App\Support\Jobs\JobSkills;
use App\Support\Student\StudentWeeklyHours;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Title('Student profile')]
class EditStudentProfile extends Component
{
    use InteractsWithPortal;
    use WithFileUploads;

    public string $house_address = '';

    public string $phone = '';

    public string $secondary_phone = '';

    public string $emergency_contact_name = '';

    public string $emergency_contact_phone = '';

    public string $preferred_contact_method = '';

    public int $max_weekly_hours = StudentWeeklyHours::DEFAULT;

    /** @var list<int|string> */
    public array $selectedSkillIds = [];

    /** @var list<string> */
    public array $otherExperiences = [];

    /** @var list<int|string> */
    public array $preferredSectorIds = [];

    /** @var list<string> */
    public array $preferredEmploymentTypes = [];

    public ?TemporaryUploadedFile $cv_upload = null;

    public ?TemporaryUploadedFile $certificate_upload = null;

    public ?TemporaryUploadedFile $transcript_upload = null;

    public function mount(): void
    {
        $user = Auth::user();

        abort_unless($user->hasAnyRole([Role::Student->value, Role::Alumni->value]), 403);

        $profile = $user->studentProfile;

        if ($profile === null || ! $profile->isComplete()) {
            $this->redirect(route('student.onboarding'), navigate: true);

            return;
        }

        $this->house_address = (string) $profile->house_address;
        $this->phone = (string) $profile->phone;
        $this->secondary_phone = (string) $profile->secondary_phone;
        $this->emergency_contact_name = (string) $profile->emergency_contact_name;
        $this->emergency_contact_phone = (string) $profile->emergency_contact_phone;
        $this->preferred_contact_method = (string) $profile->preferred_contact_method;
        $this->max_weekly_hours = StudentWeeklyHours::forProfile($profile);
        $selection = app(SaveStudentSkills::class)->selectionFromProfile($profile);
        $this->selectedSkillIds = $selection['selectedSkillIds'];
        $this->otherExperiences = $selection['otherExperiences'];
        $preferences = app(SaveStudentJobPreferences::class)->selectionFromProfile($profile);
        $this->preferredSectorIds = $preferences['preferredSectorIds'];
        $this->preferredEmploymentTypes = $preferences['preferredEmploymentTypes'];
    }

    public function save(): void
    {
        $profile = $this->profile();

        if ($profile === null) {
            $this->redirect(route('student.onboarding'), navigate: true);

            return;
        }

        $validated = $this->validate([
            'house_address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:32'],
            'secondary_phone' => ['required', 'string', 'max:32'],
            'emergency_contact_name' => ['required', 'string', 'max:255'],
            'emergency_contact_phone' => ['required', 'string', 'max:32'],
            'preferred_contact_method' => ['required', Rule::in(['email', 'phone', 'whatsapp'])],
            'max_weekly_hours' => StudentWeeklyHours::rules(),
        ]);

        $profile->update($validated);

        $this->toast(__('Profile saved.'));
    }

    public function saveSkills(SaveStudentSkills $save): void
    {
        $profile = $this->profile();

        if ($profile === null) {
            $this->redirect(route('student.onboarding'), navigate: true);

            return;
        }

        try {
            $save->handleSelection($profile, $this->selectedSkillIds, $this->otherExperiences);
        } catch (ValidationException $exception) {
            $this->setErrorBag($exception->validator->getMessageBag());

            return;
        }

        $selection = $save->selectionFromProfile($profile->fresh());
        $this->selectedSkillIds = $selection['selectedSkillIds'];
        $this->otherExperiences = $selection['otherExperiences'];
        $this->toast(__('Skills saved.'));
    }

    public function savePreferences(SaveStudentJobPreferences $save): void
    {
        $profile = $this->profile();

        if ($profile === null) {
            $this->redirect(route('student.onboarding'), navigate: true);

            return;
        }

        try {
            $save->handle($profile, $this->preferredSectorIds, $this->preferredEmploymentTypes);
        } catch (ValidationException $exception) {
            $this->setErrorBag($exception->validator->getMessageBag());

            return;
        }

        $preferences = $save->selectionFromProfile($profile->fresh());
        $this->preferredSectorIds = $preferences['preferredSectorIds'];
        $this->preferredEmploymentTypes = $preferences['preferredEmploymentTypes'];
        $this->toast(__('Preferences saved.'));
    }

    public function updatedCvUpload(): void
    {
        $this->storeStudentFile('cv_path', $this->cv_upload, 'cv_upload');
    }

    public function updatedCertificateUpload(): void
    {
        $this->storeStudentFile('certificate_path', $this->certificate_upload, 'certificate_upload');
    }

    public function updatedTranscriptUpload(): void
    {
        $this->storeStudentFile('transcript_path', $this->transcript_upload, 'transcript_upload');
    }

    protected function storeStudentFile(string $column, ?TemporaryUploadedFile $file, string $property): void
    {
        $profile = $this->profile();

        if ($profile === null || $file === null) {
            return;
        }

        $path = app(StudentDocumentStorage::class)->storeForProfile(
            $profile,
            $file,
            $profile->{$column},
            $property,
        );

        $profile->update([$column => $path]);
        $this->reset($property);
        $this->toast(__('File saved.'));
    }

    public function render()
    {
        $profile = $this->profile()?->loadMissing(['institution', 'degreeType', 'program', 'academicSession']);

        return $this->portalView(
            'livewire.settings.student-profile',
            'student-profile',
            __('Settings'),
            __('Student profile'),
            [
                'profile' => $profile,
                'catalogueSkills' => JobSkills::catalogue(),
                'catalogueSectors' => app(SaveStudentJobPreferences::class)->catalogueSectors(),
                'employmentTypeOptions' => app(SaveStudentJobPreferences::class)->employmentTypeOptions(),
            ],
            __('Student profile'),
        );
    }

    protected function profile(): ?StudentProfile
    {
        return Auth::user()?->studentProfile;
    }
}
