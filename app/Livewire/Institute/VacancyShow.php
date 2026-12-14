<?php

namespace App\Livewire\Institute;

use App\Enums\ApplicationStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Models\JobListing;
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

    public function mount(string $hash, JobIdEncoder $encoder): void
    {
        $this->institutionId();
        $id = $encoder->decode($hash);

        if ($id === null) {
            abort(404);
        }

        $institutionId = (int) Auth::user()->institution_id;

        $listing = JobListing::query()
            ->with(['employer', 'sector', 'postedByInstitution', 'creator'])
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
                'showUnregistered' => $showUnregistered,
                'stats' => $stats,
                'applications' => $applications,
                'statuses' => ApplicationStatus::cases(),
            ],
            'Career Office',
        );
    }
}
