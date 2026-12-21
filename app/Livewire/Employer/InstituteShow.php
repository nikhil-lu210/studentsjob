<?php

namespace App\Livewire\Employer;

use App\Enums\ApplicationStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\BusinessClock;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentWorkAllowance;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class InstituteShow extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public Institution $institution;

    public bool $statsOpen = false;

    public ?int $statsProfileId = null;

    public bool $listOpen = false;

    public ?string $listFilter = null;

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

    public function openCampusApplications(): void
    {
        $this->guardPartner();
        $this->statsProfileId = null;
        $this->listOpen = false;
        $this->listFilter = null;
        $this->statsOpen = true;
    }

    public function openStudentApplications(int $profileId): void
    {
        $this->guardPartner();
        $employerId = Auth::user()?->employer?->id;
        $visible = StudentProfile::query()
            ->appliedToEmployer($employerId)
            ->forInstitution($this->institution->id)
            ->whereKey($profileId)
            ->exists();

        abort_unless($visible, 404);

        $this->statsProfileId = $profileId;
        $this->listOpen = false;
        $this->listFilter = null;
        $this->statsOpen = true;
    }

    public function openApplicationList(string $filter): void
    {
        if (! $this->statsOpen || ! array_key_exists($filter, $this->listFilters())) {
            abort(404);
        }

        $this->listFilter = $filter;
        $this->listOpen = true;
    }

    public function mount(Institution $institution): void
    {
        $employer = Auth::user()?->employer;

        abort_unless($employer && $this->mayView($employer, $institution), 404);

        $this->institution = $institution;
    }

    public function render()
    {
        $employer = Auth::user()?->employer;
        $partnership = $employer?->collaborations()
            ->where('institution_id', $this->institution->id)
            ->first();
        $status = $partnership?->status;
        $isPartner = $status === EmployerInstitutionStatus::Accepted;
        $employerId = $employer?->id;
        $today = BusinessClock::todayDateString();

        $students = $isPartner
            ? $this->applicantQuery($employerId, $today)
                ->when(trim($this->search) !== '', function ($query): void {
                    $like = '%'.trim($this->search).'%';
                    $query->where(function ($inner) use ($like): void {
                        $inner->where('student_id', 'like', $like)
                            ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $like))
                            ->orWhereHas('program', fn ($program) => $program->where('name', 'like', $like));
                    });
                })
                ->orderBy('student_id')
                ->paginate($this->perPage)
            : null;

        if ($students !== null) {
            $this->annotate($students->getCollection());
        }

        $studentCount = $employerId === null
            ? 0
            : StudentProfile::query()->appliedToEmployer($employerId)->forInstitution($this->institution->id)->count();

        return $this->portalView(
            'livewire.employer.institute-show',
            'institutes',
            'Institutes',
            $this->institution->name,
            [
                'institution' => $this->institution,
                'isPartner' => $isPartner,
                'partnershipLabel' => Institutes::partnershipLabel($status),
                'applicants' => $studentCount,
                'applicationCount' => $this->applicationCount($employerId),
                'students' => $students,
                'applicationStats' => $this->applicationStats($employerId),
                'applicationList' => $this->applicationList($employerId),
            ],
            'Employer Portal',
        );
    }

    protected function mayView(Employer $employer, Institution $institution): bool
    {
        $partner = $employer->collaborations()
            ->where('institution_id', $institution->id)
            ->where('status', EmployerInstitutionStatus::Accepted)
            ->exists();

        if ($partner) {
            return true;
        }

        return JobApplication::query()
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employer->id))
            ->whereHas('studentProfile', fn ($profile) => $profile->forInstitution($institution->id))
            ->exists();
    }

    protected function applicationCount(?int $employerId): int
    {
        if ($employerId === null) {
            return 0;
        }

        return JobApplication::query()
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
            ->whereHas('studentProfile', fn ($profile) => $profile->forInstitution($this->institution->id))
            ->count();
    }

    protected function applicantQuery(?int $employerId, string $today)
    {
        return StudentProfile::query()
            ->appliedToEmployer($employerId)
            ->forInstitution($this->institution->id)
            ->with([
                'user.roles',
                'program',
                'academicSession',
                'jobApplications' => fn ($application) => $application
                    ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
                    ->latest('id'),
            ])
            ->withCount([
                'jobApplications as company_applications_count' => fn ($application) => $application
                    ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId)),
            ])
            ->withExists([
                'jobApplications as currently_hired' => fn ($application) => $this->currentHire($application, $employerId, $today, started: true),
                'jobApplications as starting_soon' => fn ($application) => $this->currentHire($application, $employerId, $today, started: false),
            ]);
    }

    /**
     * @param  Builder<JobApplication>  $application
     */
    protected function currentHire($application, ?int $employerId, string $today, bool $started): void
    {
        $application->where('status', ApplicationStatus::Accepted)
            ->whereHas('jobListing', function ($listing) use ($employerId, $today): void {
                $listing->where('employer_id', $employerId)
                    ->where(function ($ends) use ($today): void {
                        $ends->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today);
                    });
            });

        if ($started) {
            $application->where(function ($start) use ($today): void {
                $start->whereNull('offer_starts_on')->orWhereDate('offer_starts_on', '<=', $today);
            });

            return;
        }

        $application->whereDate('offer_starts_on', '>', $today);
    }

    /**
     * @param  Collection<int, StudentProfile>  $profiles
     */
    protected function annotate($profiles): void
    {
        $semesters = app(ResolveStudentSemester::class);
        $allowance = app(StudentWorkAllowance::class);
        $today = BusinessClock::now()->startOfDay();

        foreach ($profiles as $profile) {
            $alumni = $profile->user?->hasRole(Role::Alumni->value) ?? false;
            $resolution = $semesters->forProfile($profile, $today);
            $profile->setAttribute('semester_label', $this->semesterLabel($alumni, $resolution));
            $resolved = $allowance->resolve($profile->user);
            $profile->setAttribute('hours_label', $resolved['unlimited']
                ? __('No weekly cap')
                : __(':hours hrs/wk', ['hours' => $resolved['max_hours']]));
        }
    }

    /**
     * @param  array<string, mixed>|null  $resolution
     */
    protected function semesterLabel(bool $alumni, ?array $resolution): string
    {
        if ($alumni || ($resolution['reason'] ?? null) === 'after_program_end') {
            return __('Alumni');
        }

        if (($resolution['reason'] ?? null) === 'summer_break') {
            return __('Summer break');
        }

        if (($resolution['semester_number'] ?? null) && ($resolution['is_last_no_classes'] ?? false)) {
            return __('Semester :n · Thesis', ['n' => $resolution['semester_number']]);
        }

        if ($resolution['semester_number'] ?? null) {
            return __('Semester :n', ['n' => $resolution['semester_number']]);
        }

        return __('Semester not set');
    }

    protected function guardPartner(): void
    {
        $employer = Auth::user()?->employer;
        abort_unless($employer && $this->mayView($employer, $this->institution), 404);

        $partner = $employer->collaborations()
            ->where('institution_id', $this->institution->id)
            ->where('status', EmployerInstitutionStatus::Accepted)
            ->exists();

        abort_unless($partner, 404);
    }

    /**
     * @return array<string, list<ApplicationStatus>|null>
     */
    protected function listFilters(): array
    {
        return [
            'applied' => null,
            'pending' => [ApplicationStatus::Submitted, ApplicationStatus::Viewed],
            'shortlisted' => [ApplicationStatus::Shortlisted],
            'offered' => [ApplicationStatus::Offered],
            'accepted' => [ApplicationStatus::Accepted],
            'rejected' => [ApplicationStatus::Rejected],
            'declined' => [ApplicationStatus::Declined],
            'withdrawn' => [ApplicationStatus::Withdrawn],
            'left' => [ApplicationStatus::Left],
        ];
    }

    protected function campusApplications(int $employerId)
    {
        return JobApplication::query()
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
            ->whereHas('studentProfile', fn ($profile) => $profile->forInstitution($this->institution->id));
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function applicationStats(?int $employerId): ?array
    {
        if (! $this->statsOpen || $employerId === null) {
            return null;
        }

        $query = $this->statsProfileId === null
            ? $this->campusApplications($employerId)
            : JobApplication::query()
                ->where('student_profile_id', $this->statsProfileId)
                ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId));

        $applications = (clone $query)->with(['studentProfile.user', 'jobListing'])->get();
        $count = fn (ApplicationStatus ...$statuses): int => $applications
            ->filter(fn (JobApplication $application): bool => in_array($application->status, $statuses, true))
            ->count();
        $today = BusinessClock::todayDateString();
        $encoder = app(JobIdEncoder::class);
        $forStudent = $this->statsProfileId !== null;

        $active = $applications->filter(function (JobApplication $application) use ($today): bool {
            if ($application->status !== ApplicationStatus::Accepted) {
                return false;
            }

            $ends = $application->jobListing?->ends_on?->toDateString();

            return $ends === null || $ends >= $today;
        });

        $map = function (JobApplication $application) use ($encoder, $forStudent): array {
            $starts = $application->offer_starts_on?->toDateString();

            return [
                'upcoming' => $starts !== null && $starts > BusinessClock::todayDateString(),
                'name' => $forStudent ? null : ($application->studentProfile?->user?->name ?? __('Student')),
                'title' => $application->jobListing?->title ?? __('Role'),
                'url' => $application->jobListing
                    ? route('employer.jobs.show', $encoder->encode($application->jobListing->id))
                    : null,
                'when' => $application->offer_starts_on?->format('j M Y'),
                'hours' => $application->jobListing?->scheduled_hours_per_week,
            ];
        };

        $placed = $active->map($map);

        $student = $forStudent
            ? StudentProfile::query()->with('user')->find($this->statsProfileId)
            : null;

        return [
            'title' => $student?->user?->name ?? $this->institution->name,
            'intro' => $forStudent
                ? __('Applications this student sent to your company.')
                : __('Applications from this institution to your jobs.'),
            'counts' => [
                ['key' => 'applied', 'label' => __('Applied'), 'value' => $applications->count()],
                ['key' => 'pending', 'label' => __('Pending'), 'value' => $count(ApplicationStatus::Submitted, ApplicationStatus::Viewed)],
                ['key' => 'shortlisted', 'label' => __('Shortlisted'), 'value' => $count(ApplicationStatus::Shortlisted)],
                ['key' => 'offered', 'label' => __('Offered'), 'value' => $count(ApplicationStatus::Offered)],
                ['key' => 'accepted', 'label' => __('Accepted'), 'value' => $count(ApplicationStatus::Accepted)],
                ['key' => 'rejected', 'label' => __('Rejected'), 'value' => $count(ApplicationStatus::Rejected)],
                ['key' => 'declined', 'label' => __('Declined'), 'value' => $count(ApplicationStatus::Declined)],
                ['key' => 'withdrawn', 'label' => __('Withdrawn'), 'value' => $count(ApplicationStatus::Withdrawn)],
                ['key' => 'left', 'label' => __('Left'), 'value' => $count(ApplicationStatus::Left)],
            ],
            'working' => $placed->where('upcoming', false)->map(fn (array $row) => array_diff_key($row, ['upcoming' => true]))->values()->all(),
            'starting' => $placed->where('upcoming', true)->map(fn (array $row) => array_diff_key($row, ['upcoming' => true]))->values()->all(),
        ];
    }

    /**
     * @return array{title: string, rows: list<array<string, mixed>>}|null
     */
    protected function applicationList(?int $employerId): ?array
    {
        if (! $this->listOpen || $this->listFilter === null || $employerId === null) {
            return null;
        }

        $filters = $this->listFilters();
        if (! array_key_exists($this->listFilter, $filters)) {
            return null;
        }

        $statuses = $filters[$this->listFilter];
        $forStudent = $this->statsProfileId !== null;
        $query = $forStudent
            ? JobApplication::query()
                ->where('student_profile_id', $this->statsProfileId)
                ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
            : $this->campusApplications($employerId);

        $encoder = app(JobIdEncoder::class);
        $rows = $query
            ->when($statuses !== null, fn ($applications) => $applications->whereIn('status', $statuses))
            ->with(['studentProfile.user', 'jobListing'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(function (JobApplication $application) use ($encoder, $forStudent): array {
                $user = $application->studentProfile?->user;

                return [
                    'name' => $forStudent ? null : ($user?->name ?? __('Student')),
                    'initials' => $forStudent ? null : ($user?->initials() ?? '?'),
                    'profileUrl' => $forStudent || $application->studentProfile === null
                        ? null
                        : route('employer.candidates.show', $application->studentProfile),
                    'title' => $application->jobListing?->title ?? __('Role'),
                    'url' => $application->jobListing
                        ? route('employer.jobs.show', $encoder->encode($application->jobListing->id))
                        : null,
                    'appliedAt' => $application->created_at?->timezone(config('app.business_timezone'))->format('j M Y, H:i') ?? '—',
                ];
            })
            ->all();

        $title = match ($this->listFilter) {
            'pending' => __('Pending'),
            'shortlisted' => __('Shortlisted'),
            'offered' => __('Offered'),
            'accepted' => __('Accepted'),
            'rejected' => __('Rejected'),
            'declined' => __('Declined'),
            'withdrawn' => __('Withdrawn'),
            'left' => __('Left'),
            default => __('Applied'),
        };

        return ['title' => $title, 'rows' => $rows];
    }
}
