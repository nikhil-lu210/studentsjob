<?php

namespace App\Livewire\Settings;

use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\StudentProfile;
use App\Services\Student\StudentDocumentStorage;
use App\Support\Student\StudentWeeklyHours;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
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
            ['profile' => $profile],
            __('Student profile'),
        );
    }

    protected function profile(): ?StudentProfile
    {
        return Auth::user()?->studentProfile;
    }
}
