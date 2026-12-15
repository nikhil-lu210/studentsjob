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
use App\Support\Student\StudentWorkAllowance;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class InstituteShow extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public Institution $institution;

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
     * @param  \Illuminate\Database\Eloquent\Builder<JobApplication>  $application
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
     * @param  \Illuminate\Support\Collection<int, StudentProfile>  $profiles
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
}
