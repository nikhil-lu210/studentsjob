<?php

namespace App\Livewire\Institute;

use App\Actions\Institute\ReviewPostedApplication;
use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Support\Applications\ApplicationDecisionBrief;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Applications extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public string $source = 'all';

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $rejectTemplate = 'role_filled';

    public string $rejectNote = '';

    public int $offerHours = 10;

    public string $offerStartsOn = '';

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'all');
        $this->source = request()->query('source') === 'office' ? 'office' : 'all';
        $this->offerStartsOn = now()->addWeek()->toDateString();

        $open = request()->integer('application');
        if ($open > 0) {
            $this->openApplication($open, app(ReviewPostedApplication::class));
        }
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSource(): void
    {
        $this->resetPage();
    }

    public function openApplication(int $id, ReviewPostedApplication $review): void
    {
        $application = $this->findApplication($id);

        if ($this->officePosted($application)) {
            $review->markViewed(Auth::user(), $application);
        }

        $this->selectedId = $application->id;
        $this->offerHours = (int) ($application->jobListing?->scheduled_hours_per_week ?? 10);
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

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $term = trim($this->search);

        $applications = JobApplication::query()
            ->with(['studentProfile.user', 'studentProfile.program', 'jobListing.employer'])
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, function ($query) use ($institutionId): void {
                $query->whereHas('studentProfile', function ($profile) use ($institutionId): void {
                    $profile->where('institution_id', $institutionId)
                        ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
                });
            })
            ->when($this->source === 'office' && $institutionId !== null, function ($query) use ($institutionId): void {
                $query->whereHas('jobListing', function ($listing) use ($institutionId): void {
                    $listing->where('posted_by_institution_id', $institutionId);
                });
            })
            ->when($this->filter === 'pending', function ($query): void {
                $query->whereIn('status', [
                    ApplicationStatus::Submitted,
                    ApplicationStatus::Viewed,
                    ApplicationStatus::Shortlisted,
                ]);
            })
            ->when($this->filter !== 'all' && $this->filter !== 'pending', function ($query): void {
                $status = ApplicationStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->whereHas('studentProfile.user', function ($user) use ($like): void {
                        $user->where('name', 'like', $like)
                            ->orWhere('email', 'like', $like);
                    })
                        ->orWhereHas('jobListing', function ($listing) use ($like): void {
                            $listing->where('title', 'like', $like)
                                ->orWhere('company_name', 'like', $like)
                                ->orWhereHas('employer', fn ($employer) => $employer->where('company_name', 'like', $like));
                        });
                });
            })
            ->latest()
            ->paginate($this->perPage);

        $selected = $this->selectedId === null
            ? null
            : JobApplication::query()
                ->with(['studentProfile.user', 'studentProfile.program', 'studentProfile.degreeType', 'studentProfile.experiences', 'jobListing.employer'])
                ->find($this->selectedId);

        $active = match ($this->filter) {
            'pending' => 'applications-pending',
            'offered' => 'applications-offers',
            'accepted' => 'applications-placements',
            default => 'applications',
        };

        return $this->portalView(
            'livewire.institute.applications',
            $active,
            'Applications',
            'Placements',
            [
                'applications' => $applications,
                'encoder' => app(JobIdEncoder::class),
                'selected' => $selected,
                'officeCanAct' => $selected !== null && $this->officePosted($selected),
                'brief' => $selected ? app(ApplicationDecisionBrief::class)->for($selected) : null,
                'rejectTemplates' => (array) config('student_applications.reject_templates', []),
            ],
            'Career Office',
        );
    }

    protected function findApplication(int $id): JobApplication
    {
        $institutionId = Auth::user()?->institution_id;

        return JobApplication::query()
            ->with(['studentProfile.user', 'studentProfile.program', 'jobListing.employer'])
            ->whereKey($id)
            ->whereHas('studentProfile', function ($profile) use ($institutionId): void {
                $profile->where('institution_id', $institutionId)
                    ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
            })
            ->firstOrFail();
    }

    protected function officePosted(JobApplication $application): bool
    {
        $institutionId = Auth::user()?->institution_id;

        return $institutionId !== null
            && (int) $application->jobListing?->posted_by_institution_id === (int) $institutionId;
    }
}
