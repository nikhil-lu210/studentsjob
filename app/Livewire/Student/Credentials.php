<?php

namespace App\Livewire\Student;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Services\Student\StudentDocumentStorage;
use App\Support\Applications\ActivePlatformHours;
use App\Support\Demo\DemoCatalog;
use App\Support\Student\StudentWeeklyHours;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class Credentials extends Component
{
    use InteractsWithPortal;
    use WithFileUploads;

    public string $filter = 'all';

    public bool $drawerOpen = false;

    public bool $modalOpen = false;

    public ?string $selectedId = null;

    public ?TemporaryUploadedFile $cv_upload = null;

    public ?TemporaryUploadedFile $certificate_upload = null;

    public ?TemporaryUploadedFile $transcript_upload = null;

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', request()->query('section', request()->query('action', 'all')));

        if (in_array($this->filter, ['create', 'onboard'], true)) {
            $this->modalOpen = true;
        }
    }

    public function openDrawer(?string $id = null): void
    {
        $this->selectedId = $id;
        $this->drawerOpen = true;
    }

    public function openModal(): void
    {
        $this->modalOpen = true;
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
        $profile = Auth::user()?->studentProfile;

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
        $profile = Auth::user()?->studentProfile;
        $limit = StudentWeeklyHours::forProfile($profile);
        $platformHours = $profile === null ? 0 : app(ActivePlatformHours::class)->forProfile($profile);
        $outsideHours = (int) ($profile?->timetables()->latest('id')->value('outside_hours_per_week') ?? 0);
        $usedHours = $outsideHours + $platformHours;

        return $this->portalView(
            'livewire.student.credentials',
            'credentials',
            'Credentials',
            'Credentials Workspace',
            [
                'jobs' => collect(DemoCatalog::jobs()),
                'applications' => collect(DemoCatalog::applications()),
                'candidates' => collect(DemoCatalog::candidates()),
                'employers' => collect(DemoCatalog::employers()),
                'institutes' => collect(DemoCatalog::institutes()),
                'students' => collect(DemoCatalog::students()),
                'profile' => $profile,
                'auditLogs' => collect(DemoCatalog::auditLogs()),
                'usedHours' => $usedHours,
                'weeklyLimit' => $limit,
            ],
            'Student Portal',
        );
    }
}
