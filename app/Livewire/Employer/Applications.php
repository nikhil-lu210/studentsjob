<?php

namespace App\Livewire\Employer;

use App\Actions\Employer\MakeOffer;
use App\Actions\Employer\MarkApplicationViewed;
use App\Actions\Employer\RejectApplication;
use App\Actions\Employer\ShortlistApplication;
use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Support\Applications\ApplicationDecisionBrief;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentStudySummary;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Applications extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $rejectTemplate = 'role_filled';

    public string $rejectNote = '';

    public int $offerHours = 10;

    public string $offerStartsOn = '';

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'all');
        $this->offerStartsOn = now()->addWeek()->toDateString();
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function openApplication(int $id, MarkApplicationViewed $markViewed): void
    {
        $application = $this->findOwned($id);
        $markViewed->handle(Auth::user(), $application);
        $this->selectedId = $application->id;
        $this->offerHours = (int) ($application->jobListing?->scheduled_hours_per_week ?? 10);
        $this->drawerOpen = true;
    }

    public function shortlist(int $id, ShortlistApplication $action): void
    {
        $action->handle(Auth::user(), $this->findOwned($id));
        $this->toast(__('Applicant shortlisted.'));
    }

    public function reject(int $id, RejectApplication $action): void
    {
        $application = $this->findOwned($id);
        $releasingHire = $application->status === ApplicationStatus::Accepted;
        $action->handle(Auth::user(), $application, $this->rejectTemplate, $this->rejectNote);
        $this->drawerOpen = false;
        $this->rejectNote = '';
        $this->toast($releasingHire
            ? __('Hire removed. Students can apply again while this role stays published.')
            : __('Applicant rejected.'));
    }

    public function offer(int $id, MakeOffer $action): void
    {
        $action->handle(Auth::user(), $this->findOwned($id), $this->offerHours, $this->offerStartsOn);
        $this->drawerOpen = false;
        $this->toast(__('Offer sent.'));
    }

    public function render()
    {
        $employerId = Auth::user()?->employer?->id;
        $term = trim($this->search);

        $applications = JobApplication::query()
            ->with(['studentProfile.user.roles', 'studentProfile.program', 'studentProfile.institution', 'studentProfile.academicSession', 'jobListing'])
            ->when($employerId === null, fn ($query) => $query->whereRaw('1 = 0'))
            ->when($employerId !== null, fn ($query) => $query->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId)))
            ->when($this->filter === 'pending', function ($query): void {
                $query->whereIn('status', [
                    ApplicationStatus::Submitted,
                    ApplicationStatus::Viewed,
                    ApplicationStatus::Shortlisted,
                ]);
            })
            ->when(! in_array($this->filter, ['all', 'pending'], true), function ($query): void {
                $status = ApplicationStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->whereHas('studentProfile.user', function ($user) use ($like): void {
                        $user->where('name', 'like', $like);
                    })->orWhereHas('studentProfile', fn ($profile) => $profile->where('student_id', 'like', $like))
                        ->orWhereHas('jobListing', fn ($listing) => $listing->where('title', 'like', $like));
                });
            })
            ->latest()
            ->paginate($this->perPage);

        $summary = app(StudentStudySummary::class);
        $applications->getCollection()->each(function (JobApplication $application) use ($summary): void {
            $application->setAttribute('study', $summary->forProfile($application->studentProfile));
        });

        $selected = $this->selectedId === null
            ? null
            : $this->ownedQuery($employerId)->with([
                'studentProfile.user',
                'studentProfile.program',
                'studentProfile.experiences',
                'jobListing',
            ])->find($this->selectedId);

        $active = match ($this->filter) {
            'pending' => 'applications-pending',
            'offered' => 'applications-offers',
            'accepted' => 'applications-placements',
            default => 'applications',
        };

        return $this->portalView(
            'livewire.employer.applications',
            $active,
            'Applications',
            'Placements',
            [
                'applications' => $applications,
                'selected' => $selected,
                'encoder' => app(JobIdEncoder::class),
                'brief' => $selected ? app(ApplicationDecisionBrief::class)->for($selected, hideRooms: true) : null,
                'rejectTemplates' => (array) config('student_applications.reject_templates', []),
            ],
            'Employer Portal',
        );
    }

    protected function findOwned(int $id): JobApplication
    {
        return $this->ownedQuery(Auth::user()?->employer?->id)
            ->with(['jobListing', 'studentProfile.user'])
            ->findOrFail($id);
    }

    protected function ownedQuery(?int $employerId)
    {
        return JobApplication::query()
            ->when($employerId === null, fn ($query) => $query->whereRaw('1 = 0'))
            ->when($employerId !== null, fn ($query) => $query->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId)));
    }
}
