<?php

namespace App\Livewire\Institute;

use App\Actions\Employer\UnpublishJobListing;
use App\Actions\Institute\ReviewPostedApplication;
use App\Enums\ApplicationStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Support\Applications\ApplicationDecisionBrief;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class VacancyShow extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public JobListing $listing;

    public string $hash = '';

    public string $filter = 'all';

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $rejectTemplate = 'role_filled';

    public string $rejectNote = '';

    public int $offerHours = 10;

    public string $offerStartsOn = '';

    public function mount(string $hash, JobIdEncoder $encoder): void
    {
        $this->offerStartsOn = now()->addWeek()->toDateString();
        $this->institutionId();
        $id = $encoder->decode($hash);

        if ($id === null) {
            abort(404);
        }

        $institutionId = (int) Auth::user()->institution_id;

        $listing = JobListing::query()
            ->with(['employer', 'sector', 'postedByInstitution', 'creator', 'skills.skill'])
            ->withCount('applications')
            ->where(function ($q) use ($institutionId): void {
                $q->where('posted_by_institution_id', $institutionId)
                    ->orWhereHas('employer.collaborations', function ($collab) use ($institutionId): void {
                        $collab->where('institution_id', $institutionId)
                            ->where('status', EmployerInstitutionStatus::Accepted);
                    });
            })
            ->findOrFail($id);

        Gate::authorize('view', $listing);

        $this->listing = $listing;
        $this->hash = $hash;
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function openApplication(int $id, ReviewPostedApplication $review): void
    {
        $application = $this->findApplication($id);

        if ($this->officePosted()) {
            $review->markViewed(Auth::user(), $application);
        }

        $this->selectedId = $application->id;
        $this->offerHours = (int) ($this->listing->scheduled_hours_per_week ?? 10);
        $this->drawerOpen = true;
    }

    public function shortlist(int $id, ReviewPostedApplication $review): void
    {
        $review->shortlist(Auth::user(), $this->findApplication($id));
        $this->toast(__('Applicant shortlisted.'));
    }

    public function reject(int $id, ReviewPostedApplication $review): void
    {
        $review->reject(Auth::user(), $this->findApplication($id), $this->rejectTemplate, $this->rejectNote);
        $this->drawerOpen = false;
        $this->rejectNote = '';
        $this->toast(__('Applicant rejected.'));
    }

    public function offer(int $id, ReviewPostedApplication $review): void
    {
        $review->offer(Auth::user(), $this->findApplication($id), $this->offerHours, $this->offerStartsOn);
        $this->drawerOpen = false;
        $this->toast(__('Offer sent.'));
    }

    public function unpublish(UnpublishJobListing $action): void
    {
        Gate::authorize('unpublish', $this->listing);

        $action->handle($this->listing, Auth::user(), JobListingLifecycleStatus::Paused->value);
        $this->listing->refresh();
        $this->toast(__('Listing unpublished.'));
    }

    public function render()
    {
        $canEdit = Gate::allows('update', $this->listing);
        $showUnregistered = Gate::allows('seeUnregisteredCompany', $this->listing);
        $term = trim($this->search);

        $counts = JobApplication::query()
            ->where('job_listing_id', $this->listing->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'applications' => (int) $counts->sum(),
            'viewed' => (int) $counts->only([
                ApplicationStatus::Viewed->value,
                ApplicationStatus::Shortlisted->value,
                ApplicationStatus::Offered->value,
                ApplicationStatus::Accepted->value,
                ApplicationStatus::Declined->value,
                ApplicationStatus::Rejected->value,
            ])->sum(),
            'shortlisted' => (int) ($counts[ApplicationStatus::Shortlisted->value] ?? 0),
            'offered' => (int) ($counts[ApplicationStatus::Offered->value] ?? 0)
                + (int) ($counts[ApplicationStatus::Accepted->value] ?? 0)
                + (int) ($counts[ApplicationStatus::Declined->value] ?? 0),
            'accepted' => (int) ($counts[ApplicationStatus::Accepted->value] ?? 0),
        ];

        $selected = $this->selectedId === null
            ? null
            : $this->findApplication($this->selectedId);

        $applications = JobApplication::query()
            ->with(['studentProfile.user'])
            ->where('job_listing_id', $this->listing->id)
            ->when($this->filter !== 'all', function ($query): void {
                $status = ApplicationStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->whereHas('studentProfile.user', function ($user) use ($like): void {
                    $user->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->latest()
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.institute.vacancy-show',
            'vacancies',
            'Vacancies',
            'View listing',
            [
                'canEdit' => $canEdit,
                'canUnpublish' => Auth::user() !== null && $this->listing->is_published && Gate::allows('unpublish', $this->listing),
                'showUnregistered' => $showUnregistered,
                'stats' => $stats,
                'applications' => $applications,
                'statuses' => ApplicationStatus::cases(),
                'selected' => $selected,
                'officeCanAct' => $selected !== null && $this->officePosted(),
                'brief' => $selected ? app(ApplicationDecisionBrief::class)->for($selected) : null,
                'rejectTemplates' => (array) config('student_applications.reject_templates', []),
            ],
            'Career Office',
        );
    }

    protected function findApplication(int $id): JobApplication
    {
        return JobApplication::query()
            ->with(['studentProfile.user', 'studentProfile.program', 'studentProfile.degreeType', 'studentProfile.experiences', 'jobListing.employer'])
            ->where('job_listing_id', $this->listing->id)
            ->whereKey($id)
            ->firstOrFail();
    }

    protected function officePosted(): bool
    {
        $institutionId = Auth::user()?->institution_id;

        return $institutionId !== null
            && (int) $this->listing->posted_by_institution_id === (int) $institutionId;
    }
}
