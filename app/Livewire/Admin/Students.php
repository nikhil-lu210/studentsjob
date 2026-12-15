<?php

namespace App\Livewire\Admin;

use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use App\Support\Admin\ApplicationBreakdown;
use App\Support\Student\StudentStudySummary;
use Livewire\Component;

class Students extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public bool $statsOpen = false;

    public bool $listOpen = false;

    public ?int $statsProfileId = null;

    public ?string $listFilter = null;

    public function mount(): void
    {
        $filter = (string) request()->query('filter', 'all');
        $this->filter = in_array($filter, ['all', 'pending', 'alumni'], true) ? $filter : 'all';
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatsOpen(bool $open): void
    {
        if (! $open) {
            $this->statsProfileId = null;
            $this->listOpen = false;
            $this->listFilter = null;
        }
    }

    public function updatedListOpen(bool $open): void
    {
        if (! $open) {
            $this->listFilter = null;
        }
    }

    public function openStudentApplications(int $profileId): void
    {
        $this->profile($profileId);
        $this->statsProfileId = $profileId;
        $this->listOpen = false;
        $this->listFilter = null;
        $this->statsOpen = true;
    }

    public function openApplicationList(string $filter): void
    {
        if ($this->statsProfileId === null || ! array_key_exists($filter, app(ApplicationBreakdown::class)->filters())) {
            abort(404);
        }

        $this->listFilter = $filter;
        $this->listOpen = true;
    }

    public function render()
    {
        $term = trim($this->search);

        $students = StudentProfile::query()
            ->with(['user.roles', 'institution', 'program', 'academicSession'])
            ->withCount('jobApplications')
            ->when($this->filter === 'pending', fn ($query) => $query->where('documents_status', DocumentsStatus::Pending))
            ->when($this->filter === 'alumni', fn ($query) => $query->whereHas(
                'user.roles',
                fn ($roles) => $roles->where('name', Role::Alumni->value),
            ))
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('student_id', 'like', $like)
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $like)->orWhere('email', 'like', $like))
                        ->orWhereHas('institution', fn ($institution) => $institution->where('name', 'like', $like))
                        ->orWhereHas('program', fn ($program) => $program->where('name', 'like', $like));
                });
            })
            ->latest('id')
            ->paginate($this->perPage);

        $summary = app(StudentStudySummary::class);
        $students->getCollection()->each(function (StudentProfile $student) use ($summary): void {
            $student->setAttribute('study', $summary->forProfile($student));
        });

        return $this->portalView(
            'livewire.admin.students',
            $this->navKey(),
            'Students',
            'All Students',
            [
                'students' => $students,
                'applicationStats' => $this->applicationStats(),
                'applicationList' => $this->applicationList(),
            ],
            'Super Admin',
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function applicationStats(): ?array
    {
        if (! $this->statsOpen || $this->statsProfileId === null) {
            return null;
        }

        $profile = $this->profile($this->statsProfileId);

        return app(ApplicationBreakdown::class)->stats(
            JobApplication::query()->where('student_profile_id', $profile->id),
            $profile->user?->name ?: __('Student'),
            true,
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function applicationList(): ?array
    {
        if (! $this->listOpen || $this->listFilter === null || $this->statsProfileId === null) {
            return null;
        }

        $profile = $this->profile($this->statsProfileId);

        return app(ApplicationBreakdown::class)->list(
            JobApplication::query()->where('student_profile_id', $profile->id),
            $this->listFilter,
        );
    }

    protected function profile(int $profileId): StudentProfile
    {
        return StudentProfile::query()->with('user')->whereKey($profileId)->firstOrFail();
    }

    protected function navKey(): string
    {
        return match ($this->filter) {
            'pending' => 'students-pending',
            'alumni' => 'students-alumni',
            default => 'students',
        };
    }
}
