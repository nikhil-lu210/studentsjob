<?php

namespace App\Livewire\Admin;

use App\Enums\ApplicationStatus;
use App\Enums\DocumentsStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\AcademicSession;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobListing;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Admin\InstitutionCohortStats;
use App\Support\Student\StudentStudySummary;
use Illuminate\Support\Collection;
use Livewire\Attributes\Url;
use Livewire\Component;
use Spatie\Permission\Models\Role as RoleModel;

class InstituteShow extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public Institution $institution;

    #[Url(except: 'overview')]
    public string $tab = 'overview';

    public string $studentFilter = 'all';

    public function mount(Institution $institution): void
    {
        $this->institution = $institution;
        if (! $this->allowedTab($this->tab)) {
            $this->tab = 'overview';
        }
    }

    public function updatedTab(): void
    {
        if (! $this->allowedTab($this->tab)) {
            $this->tab = 'overview';
        }

        $this->search = '';
        $this->studentFilter = 'all';
        $this->resetPage();
    }

    public function updatedStudentFilter(): void
    {
        $this->resetPage();
    }

    public function toggleActive(): void
    {
        $this->institution->is_active = ! $this->institution->is_active;
        $this->institution->save();

        $this->toast($this->institution->is_active
            ? __('Institute activated.')
            : __('Institute deactivated. New collaboration requests to this campus stop.'));
    }

    public function render()
    {
        $tab = $this->allowedTab($this->tab) ? $this->tab : 'overview';

        return $this->portalView(
            'livewire.admin.institute-show',
            'institutes',
            'Institutes',
            $this->institution->name,
            [
                'institution' => $this->institution,
                'tab' => $tab,
                'officers' => $tab === 'overview' ? $this->officers() : collect(),
                'cohort' => $tab === 'overview' ? app(InstitutionCohortStats::class)->forInstitution($this->institution) : null,
                'partnerCount' => EmployerInstitution::query()
                    ->where('institution_id', $this->institution->id)
                    ->where('status', EmployerInstitutionStatus::Accepted)
                    ->count(),
                'openingCount' => JobListing::query()
                    ->where('posted_by_institution_id', $this->institution->id)
                    ->count(),
                'students' => $tab === 'students' ? $this->studentRows() : null,
                'employerRows' => $tab === 'employers' ? $this->employerRows() : null,
                'employerBars' => $tab === 'employers' ? $this->employerBars() : [],
                'openings' => $tab === 'openings' ? $this->openingRows() : null,
                'openingBars' => $tab === 'openings' ? $this->openingBars() : [],
                'programs' => $tab === 'academics' ? $this->programs() : collect(),
                'sessions' => $tab === 'academics' ? $this->sessions() : collect(),
            ],
            'Super Admin',
        );
    }

    protected function officers(): Collection
    {
        if (! RoleModel::query()->where('name', Role::Institute->value)->where('guard_name', 'web')->exists()) {
            return collect();
        }

        return User::query()
            ->role(Role::Institute->value)
            ->where('institution_id', $this->institution->id)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    }

    protected function studentRows()
    {
        $summary = app(StudentStudySummary::class);
        $term = mb_strtolower(trim($this->search));

        $rows = StudentProfile::query()
            ->forInstitution($this->institution->id)
            ->with(['user.roles', 'program', 'academicSession', 'institution'])
            ->withCount('jobApplications')
            ->get()
            ->map(function (StudentProfile $profile) use ($summary): array {
                $study = $summary->forProfile($profile);
                $alumni = $profile->user?->hasRole(Role::Alumni->value) ?? false;
                $semester = $study['semester'];

                $bucket = match (true) {
                    $alumni || $semester === __('Alumni') => 'alumni',
                    str_contains($semester, 'Thesis') => 'final',
                    $semester === __('Semester not set') => 'other',
                    default => 'running',
                };

                return [
                    'id' => $profile->id,
                    'name' => $profile->user?->name ?: '—',
                    'email' => $profile->user?->email ?: '—',
                    'student_id' => $profile->student_id ?: '—',
                    'programme' => $study['programme'],
                    'semester' => $semester,
                    'hours' => $study['hours'],
                    'bucket' => $bucket,
                    'documents' => $profile->documents_status?->value ?? DocumentsStatus::Pending->value,
                    'applications' => (int) $profile->job_applications_count,
                ];
            })
            ->when($this->studentFilter === 'pending', fn (Collection $rows) => $rows->where('documents', DocumentsStatus::Pending->value))
            ->when(in_array($this->studentFilter, ['running', 'final', 'alumni', 'other'], true), fn (Collection $rows) => $rows->where('bucket', $this->studentFilter))
            ->when($term !== '', function (Collection $rows) use ($term): Collection {
                return $rows->filter(function (array $row) use ($term): bool {
                    $haystack = mb_strtolower($row['name'].' '.$row['email'].' '.$row['student_id'].' '.$row['programme']);

                    return str_contains($haystack, $term);
                })->values();
            })
            ->sortBy('name')
            ->values();

        return $this->paginateCollection($rows);
    }

    protected function employerRows()
    {
        $term = trim($this->search);

        return EmployerInstitution::query()
            ->where('institution_id', $this->institution->id)
            ->with(['employer.user'])
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->whereHas('employer', function ($employer) use ($like): void {
                    $employer->where('company_name', 'like', $like)
                        ->orWhereHas('user', fn ($user) => $user->where('email', 'like', $like));
                });
            })
            ->orderBy('status')
            ->orderByDesc('updated_at')
            ->paginate($this->perPage);
    }

    /**
     * @return list<array{label: string, value: int, color: string}>
     */
    protected function employerBars(): array
    {
        $counts = EmployerInstitution::query()
            ->where('institution_id', $this->institution->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            ['label' => __('Accepted'), 'value' => (int) ($counts[EmployerInstitutionStatus::Accepted->value] ?? 0), 'color' => '#16a34a'],
            ['label' => __('Pending'), 'value' => (int) ($counts[EmployerInstitutionStatus::Pending->value] ?? 0), 'color' => '#d97706'],
            ['label' => __('Declined'), 'value' => (int) ($counts[EmployerInstitutionStatus::Rejected->value] ?? 0), 'color' => '#dc2626'],
            ['label' => __('Ended'), 'value' => (int) ($counts[EmployerInstitutionStatus::Ended->value] ?? 0), 'color' => '#64748b'],
        ];
    }

    protected function openingRows()
    {
        $term = trim($this->search);

        return JobListing::query()
            ->where('posted_by_institution_id', $this->institution->id)
            ->with('employer')
            ->withCount([
                'applications',
                'applications as hired_count' => fn ($query) => $query->where('status', ApplicationStatus::Accepted->value),
            ])
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('title', 'like', $like)->orWhere('company_name', 'like', $like);
                });
            })
            ->latest('id')
            ->paginate($this->perPage);
    }

    /**
     * @return list<array{label: string, value: int, color: string}>
     */
    protected function openingBars(): array
    {
        $counts = JobListing::query()
            ->where('posted_by_institution_id', $this->institution->id)
            ->selectRaw('lifecycle_status, COUNT(*) as total')
            ->groupBy('lifecycle_status')
            ->pluck('total', 'lifecycle_status');

        return [
            ['label' => __('Active'), 'value' => (int) ($counts['published'] ?? 0), 'color' => '#16a34a'],
            ['label' => __('Paused'), 'value' => (int) ($counts['paused'] ?? 0), 'color' => '#d97706'],
            ['label' => __('Closed'), 'value' => (int) ($counts['closed'] ?? 0), 'color' => '#64748b'],
            ['label' => __('Draft'), 'value' => (int) ($counts['draft'] ?? 0), 'color' => '#2563eb'],
        ];
    }

    protected function programs(): Collection
    {
        return Program::query()
            ->where('institution_id', $this->institution->id)
            ->with('degreeType')
            ->withCount('students')
            ->orderBy('name')
            ->get();
    }

    protected function sessions(): Collection
    {
        return AcademicSession::query()
            ->where('institution_id', $this->institution->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    protected function allowedTab(string $tab): bool
    {
        return in_array($tab, ['overview', 'students', 'employers', 'openings', 'academics'], true);
    }
}
