<?php

namespace App\Livewire\Student;

use App\Actions\Student\EvaluateListingCompliance;
use App\Enums\ComplianceDecisionContext;
use App\Enums\EmploymentType;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Sector;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Jobs\JobSkills;
use App\Support\Student\StudentCanApply;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Jobs extends Component
{
    use InteractsWithPortal;
    use WithPagination;

    public string $filter = 'all';

    #[Url(except: '')]
    public string $search = '';

    public string $hours = 'any';

    public string $sector = '';

    public bool $sponsorship = false;

    public function mount(): void
    {
        $incoming = (string) request()->query('filter', request()->query('section', request()->query('action', 'all')));

        if (in_array($incoming, ['visa', 'sponsorship'], true)) {
            $this->sponsorship = true;
            $this->filter = 'all';

            return;
        }

        $this->filter = match ($incoming) {
            'part-time' => 'part_time',
            'full-time' => 'full_time',
            'part_time', 'full_time', 'internship' => $incoming,
            default => 'all',
        };
    }

    public function updatingFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingHours(): void
    {
        $this->resetPage();
    }

    public function updatingSector(): void
    {
        $this->resetPage();
    }

    public function updatingSponsorship(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->filter = 'all';
        $this->search = '';
        $this->hours = 'any';
        $this->sector = '';
        $this->sponsorship = false;
        $this->resetPage();
    }

    public function render(JobIdEncoder $encoder, EvaluateListingCompliance $evaluate)
    {
        $user = Auth::user();
        $base = JobListing::query()
            ->openToStudents()
            ->visibleToStudentInstitution($user?->campusId())
            ->withinWorkAllowance($user);

        $sectors = Sector::query()
            ->whereIn('id', (clone $base)->whereNotNull('sector_id')->distinct()->pluck('sector_id'))
            ->orderBy('name')
            ->get(['id', 'name']);

        $query = JobSkills::rankByPreferred(
            $this->applyFilters(clone $base)
                ->with(['sector', 'skills.skill'])
                ->withHiredCount(),
            $user?->studentProfile,
        );

        $jobs = $query->paginate(10)->through(function (JobListing $job) use ($encoder, $evaluate, $user) {
            $job->setAttribute('hash', $encoder->encode($job->id));
            $job->setAttribute('constraint_ok', true);
            $job->setAttribute('constraint_reason', null);

            if ($user?->studentProfile !== null) {
                $result = $evaluate->handle(
                    $user,
                    $job,
                    ComplianceDecisionContext::View,
                    persist: false,
                );
                $job->setAttribute('constraint_ok', $result->allowsApply());
                $job->setAttribute(
                    'constraint_reason',
                    $result->allowsApply() ? null : $result->primaryReason(),
                );
            }

            return $job;
        });

        $profileId = $user?->studentProfile?->id;
        $applications = $profileId === null
            ? collect()
            : JobApplication::query()
                ->where('student_profile_id', $profileId)
                ->whereIn('job_listing_id', $jobs->getCollection()->pluck('id'))
                ->get()
                ->keyBy('job_listing_id');

        return $this->portalView(
            'livewire.student.jobs',
            'jobs',
            'Jobs',
            'Jobs Workspace',
            [
                'jobs' => $jobs,
                'applications' => $applications,
                'sectors' => $sectors,
                'filtersActive' => $this->filtersActive(),
                'studentProfile' => $user?->studentProfile,
                'canApply' => StudentCanApply::check($user),
            ],
            'Student Portal',
        );
    }

    protected function applyFilters(Builder $query): Builder
    {
        $type = match ($this->filter) {
            'part_time', 'part-time' => EmploymentType::PartTime,
            'full_time', 'full-time' => EmploymentType::FullTime,
            'internship' => EmploymentType::Internship,
            default => null,
        };

        if ($type !== null) {
            $query->where('employment_type', $type);
        }

        if ($this->sponsorship || in_array($this->filter, ['sponsorship', 'visa'], true)) {
            $query->where('sponsorship_offered', true);
        }

        $search = trim($this->search);
        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function (Builder $inner) use ($like): void {
                $inner->where('title', 'like', $like)
                    ->orWhere('company_name', 'like', $like)
                    ->orWhere('location', 'like', $like);
            });
        }

        $query = match ($this->hours) {
            '10' => $query->where('scheduled_hours_per_week', '<=', 10),
            '20' => $query->where('scheduled_hours_per_week', '<=', 20),
            'over20' => $query->where('scheduled_hours_per_week', '>', 20),
            default => $query,
        };

        if ($this->sector !== '') {
            $query->where('sector_id', (int) $this->sector);
        }

        return $query;
    }

    protected function filtersActive(): bool
    {
        return $this->filter !== 'all'
            || trim($this->search) !== ''
            || $this->hours !== 'any'
            || $this->sector !== ''
            || $this->sponsorship;
    }
}
