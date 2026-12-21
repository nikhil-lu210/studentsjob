<?php

namespace App\Livewire\Admin;

use App\Actions\Employer\UnpublishJobListing;
use App\Enums\ApplicationStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Support\Admin\ApplicationBreakdown;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;

class JobShow extends Component
{
    use InteractsWithPortal;

    public JobListing $listing;

    #[Url(except: 'listing')]
    public string $tab = 'listing';

    public bool $statsOpen = false;

    public bool $listOpen = false;

    public ?string $listFilter = null;

    public function mount(string $hash, JobIdEncoder $encoder): void
    {
        $listing = $encoder->findAny($hash);

        if ($listing === null) {
            abort(404);
        }

        $this->listing = $listing->load(['employer', 'postedByInstitution', 'sector', 'creator', 'reports.user', 'skills.skill']);
    }

    public function showTab(string $tab): void
    {
        if (! in_array($tab, ['listing', 'applications'], true)) {
            return;
        }

        $this->tab = $tab;
    }

    public function updatedStatsOpen(bool $open): void
    {
        if (! $open) {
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

    public function openApplications(bool $hired = false): void
    {
        $this->listFilter = $hired ? 'accepted' : null;
        $this->listOpen = $hired;
        $this->statsOpen = true;
    }

    public function openApplicationList(string $filter): void
    {
        if (! array_key_exists($filter, app(ApplicationBreakdown::class)->filters())) {
            abort(404);
        }

        $this->listFilter = $filter;
        $this->listOpen = true;
    }

    public function unpublish(UnpublishJobListing $action): void
    {
        $action->handle($this->listing, Auth::user(), JobListingLifecycleStatus::Paused->value);
        $this->listing->refresh();
        $this->toast(__('Listing unpublished.'));
    }

    public function render()
    {
        $applications = JobApplication::query()->where('job_listing_id', $this->listing->id);

        return $this->portalView(
            'livewire.admin.job-show',
            $this->navKey(),
            'Vacancies',
            $this->listing->title,
            [
                'listing' => $this->listing,
                'applicationCount' => (clone $applications)->count(),
                'hiredCount' => (clone $applications)->where('status', ApplicationStatus::Accepted->value)->count(),
                'applicationStats' => $this->statsOpen
                    ? app(ApplicationBreakdown::class)->stats(clone $applications, $this->listing->title, false, true, false)
                    : null,
                'applicationList' => $this->listOpen && $this->listFilter !== null
                    ? app(ApplicationBreakdown::class)->list(clone $applications, $this->listFilter, true, false)
                    : null,
                'applications' => $this->listing->applications()
                    ->with(['studentProfile.user', 'studentProfile.institution', 'studentProfile.program'])
                    ->latest('id')
                    ->get(),
            ],
            'Super Admin',
        );
    }

    protected function navKey(): string
    {
        return match ($this->listing->lifecycle_status) {
            JobListingLifecycleStatus::Published => 'jobs-published',
            JobListingLifecycleStatus::Paused => 'jobs-paused',
            default => 'jobs',
        };
    }
}
