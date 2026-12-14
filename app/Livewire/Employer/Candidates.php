<?php

namespace App\Livewire\Employer;

use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Candidates extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public function mount(): void
    {
        $filter = request()->query('filter');
        $mapped = [
            'new' => 'submitted',
            'submitted' => 'submitted',
            'shortlisted' => 'shortlisted',
            'interview' => 'offered',
            'offered' => 'offered',
        ];

        if (is_string($filter) && isset($mapped[$filter])) {
            $this->filter = $mapped[$filter];
        }
    }

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function openDrawer(int $id): void
    {
        $profile = $this->visibleStudents()->whereKey($id)->first();

        if ($profile === null) {
            return;
        }

        $this->selectedId = $profile->id;
        $this->drawerOpen = true;
    }

    public function render()
    {
        $employerId = Auth::user()?->employer?->id;
        $term = trim($this->search);

        $students = $this->visibleStudents()
            ->with([
                'user',
                'program.degreeType',
                'institution',
                'jobApplications' => fn ($application) => $application
                    ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
                    ->with('jobListing')
                    ->latest('id'),
            ])
            ->when($this->filter !== 'all', function ($query) use ($employerId): void {
                $status = ApplicationStatus::tryFrom($this->filter);
                if ($status === null) {
                    return;
                }

                $query->whereHas('jobApplications', function ($application) use ($employerId, $status): void {
                    $application->where('status', $status)
                        ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId));
                });
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('student_id', 'like', $like)
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $like)->orWhere('email', 'like', $like))
                        ->orWhereHas('program', fn ($program) => $program->where('name', 'like', $like));
                });
            })
            ->latest('id')
            ->paginate($this->perPage);

        $selected = $this->selectedId
            ? $this->visibleStudents()->with([
                'user',
                'program',
                'institution',
                'jobApplications' => fn ($application) => $application
                    ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
                    ->with('jobListing')
                    ->latest('id'),
            ])->whereKey($this->selectedId)->first()
            : null;

        $counts = [
            'all' => $this->visibleStudents()->count(),
            'submitted' => $this->countStatus(ApplicationStatus::Submitted, $employerId),
            'shortlisted' => $this->countStatus(ApplicationStatus::Shortlisted, $employerId),
            'offered' => $this->countStatus(ApplicationStatus::Offered, $employerId),
        ];

        return $this->portalView(
            'livewire.employer.candidates',
            'candidates',
            'Candidates',
            'Applicants',
            compact('students', 'selected', 'counts'),
            'Employer Portal',
        );
    }

    protected function visibleStudents()
    {
        return StudentProfile::query()->appliedToEmployer(Auth::user()?->employer?->id);
    }

    protected function countStatus(ApplicationStatus $status, ?int $employerId): int
    {
        return $this->visibleStudents()
            ->whereHas('jobApplications', function ($application) use ($employerId, $status): void {
                $application->where('status', $status)
                    ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId));
            })
            ->count();
    }

}
