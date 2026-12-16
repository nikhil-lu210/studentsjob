<?php

namespace App\Livewire\Admin;

use App\Actions\Employer\EndEmployerCollaboration;
use App\Actions\Employer\NotifyEmployerOfCollaboration;
use App\Actions\Employer\NotifyInstitutionStudentsOfPartner;
use App\Enums\ApplicationStatus;
use App\Enums\DocumentsStatus;
use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\AcademicSession;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\PortalNotice;
use App\Support\Admin\ApplicationBreakdown;
use App\Support\Admin\InstitutionCohortStats;
use App\Support\Notifications\PortalNotifier;
use App\Support\Student\StudentStudySummary;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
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

    public bool $statsOpen = false;

    public ?int $statsProfileId = null;

    public ?int $statsListingId = null;

    public ?int $statsEmployerId = null;

    public bool $listOpen = false;

    public ?string $listFilter = null;

    public bool $editOpen = false;

    public bool $impersonateOpen = false;

    public ?int $impersonateUserId = null;

    public string $editName = '';

    public string $editDomain = '';

    public string $editEmail = '';

    public string $editLabel = '';

    public bool $banOpen = false;

    public ?int $banProfileId = null;

    public string $banReason = '';

    public bool $addEmployerOpen = false;

    public string $employerSearch = '';

    public bool $endOpen = false;

    public ?int $endCollaborationId = null;

    public string $endReason = '';

    public function mount(Institution $institution): void
    {
        $this->institution = $institution;
        if (! $this->allowedTab($this->tab)) {
            $this->tab = 'overview';
        }
    }

    public function showTab(string $tab): void
    {
        $this->tab = $this->allowedTab($tab) ? $tab : 'overview';
        $this->search = '';
        $this->studentFilter = 'all';
        $this->addEmployerOpen = false;
        $this->resetPage();
    }

    public function openEdit(): void
    {
        $this->editName = $this->institution->name;
        $this->editDomain = (string) $this->institution->domain;
        $this->editEmail = (string) $this->institution->support_email;
        $this->editLabel = (string) $this->institution->support_label;
        $this->resetErrorBag();
        $this->editOpen = true;
    }

    public function saveInstitution(): void
    {
        $this->validate([
            'editName' => ['required', 'string', 'max:255'],
            'editDomain' => ['nullable', 'string', 'max:255', Rule::unique(Institution::class, 'domain')->ignore($this->institution->id)],
            'editEmail' => ['nullable', 'email', 'max:255'],
            'editLabel' => ['nullable', 'string', 'max:255'],
        ]);

        $domain = Str::lower(trim($this->editDomain));
        $name = trim($this->editName);
        $slug = $this->uniqueSlug($name);

        $this->institution->fill([
            'name' => $name,
            'slug' => $slug,
            'domain' => $domain !== '' ? $domain : null,
            'support_email' => trim($this->editEmail) !== '' ? trim($this->editEmail) : null,
            'support_label' => trim($this->editLabel) !== '' ? trim($this->editLabel) : null,
        ])->save();

        $this->editOpen = false;
        $this->toast(__('Institute updated.'));
    }

    public function openBan(int $profileId): void
    {
        $this->campusProfile($profileId);
        $this->banProfileId = $profileId;
        $this->banReason = '';
        $this->resetErrorBag();
        $this->banOpen = true;
    }

    public function banStudent(PlainTextSanitizer $sanitizer, PortalNotifier $notifier): void
    {
        $reason = $sanitizer->clean($this->banReason);

        if (mb_strlen($reason) < 5) {
            throw ValidationException::withMessages([
                'banReason' => __('A reason of at least 5 characters is required.'),
            ]);
        }

        $profile = $this->campusProfile((int) $this->banProfileId);
        $user = $profile->user;

        if ($user === null || $user->hasRole(Role::Superadmin->value)) {
            abort(403);
        }

        $user->banned_at = now();
        $user->save();
        DB::table('sessions')->where('user_id', $user->id)->delete();

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['reason' => $reason, 'institution_id' => $this->institution->id])
            ->log('student.banned');

        $notifier->send($user, new PortalNotice(
            __('Account suspended'),
            __('Your account was suspended. :reason', ['reason' => $reason]),
            '/login',
            __('Sign in'),
        ));

        $this->banOpen = false;
        $this->toast(__('Student banned. They can no longer sign in.'));
    }

    public function unbanStudent(int $profileId, PortalNotifier $notifier): void
    {
        $profile = $this->campusProfile($profileId);
        $user = $profile->user;

        if ($user === null) {
            abort(404);
        }

        $user->banned_at = null;
        $user->save();

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['institution_id' => $this->institution->id])
            ->log('student.unbanned');

        $notifier->send($user, new PortalNotice(
            __('Account restored'),
            __('Your account can sign in again.'),
            '/login',
            __('Sign in'),
        ));

        $this->toast(__('Student restored.'));
    }

    public function openImpersonate(int $userId): void
    {
        $this->impersonateUserId = $userId;
        $this->impersonateOpen = true;
    }

    public function openAddEmployer(): void
    {
        $this->tab = 'employers';
        $this->employerSearch = '';
        $this->addEmployerOpen = true;
    }

    public function startCollaboration(int $employerId): void
    {
        $employer = Employer::query()
            ->whereKey($employerId)
            ->where('approval_status', EmployerApprovalStatus::Approved)
            ->firstOrFail();

        $collaboration = EmployerInstitution::query()->firstOrNew([
            'employer_id' => $employer->id,
            'institution_id' => $this->institution->id,
        ]);

        if ($collaboration->exists && $collaboration->status === EmployerInstitutionStatus::Accepted) {
            $this->toast(__('This employer is already a partner.'));

            return;
        }

        $collaboration->fill([
            'status' => EmployerInstitutionStatus::Accepted,
            'rejection_reason' => null,
            'responded_at' => now(),
            'responded_by' => Auth::id(),
        ]);
        $collaboration->save();

        activity()
            ->causedBy(Auth::user())
            ->performedOn($collaboration)
            ->withProperties([
                'employer_id' => $employer->id,
                'institution_id' => $this->institution->id,
            ])
            ->log('employer.collaboration.started');

        $employer->loadMissing('user');
        app(NotifyEmployerOfCollaboration::class)->started($employer, $this->institution);
        app(NotifyInstitutionStudentsOfPartner::class)->handle($employer, $this->institution);

        $this->toast(__('Collaboration started.'));
    }

    public function openEndCollaboration(int $collaborationId): void
    {
        $this->campusCollaboration($collaborationId);
        $this->endCollaborationId = $collaborationId;
        $this->endReason = '';
        $this->resetErrorBag();
        $this->endOpen = true;
    }

    public function endCollaboration(EndEmployerCollaboration $action): void
    {
        $collaboration = $this->campusCollaboration((int) $this->endCollaborationId);

        try {
            $action->handle($collaboration, Auth::user(), $this->endReason);
        } catch (ValidationException $exception) {
            $message = collect($exception->errors())->flatten()->first();
            $this->addError('endReason', is_string($message) ? $message : __('Could not end this collaboration.'));

            return;
        }

        $this->endOpen = false;
        $this->toast(__('Collaboration ended.'));
    }

    public function updatedStudentFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatsOpen(bool $open): void
    {
        if (! $open) {
            $this->statsProfileId = null;
            $this->statsListingId = null;
            $this->statsEmployerId = null;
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

    public function openStudentApplications(int $profileId): void
    {
        $this->campusProfile($profileId);
        $this->statsProfileId = $profileId;
        $this->statsListingId = null;
        $this->statsEmployerId = null;
        $this->listOpen = false;
        $this->listFilter = null;
        $this->statsOpen = true;
    }

    public function openListingApplications(int $listingId, bool $hired = false): void
    {
        $this->campusListing($listingId);
        $this->statsListingId = $listingId;
        $this->statsProfileId = null;
        $this->statsEmployerId = null;
        $this->listFilter = $hired ? 'accepted' : null;
        $this->listOpen = $hired;
        $this->statsOpen = true;
    }

    public function openEmployerApplications(int $employerId, bool $hired = false): void
    {
        $employer = $this->campusEmployer($employerId);
        $this->statsEmployerId = $employer->id;
        $this->statsProfileId = null;
        $this->statsListingId = null;
        $this->listFilter = $hired ? 'accepted' : null;
        $this->listOpen = $hired;
        $this->statsOpen = true;
    }

    public function openApplicationList(string $filter): void
    {
        if (! array_key_exists($filter, app(ApplicationBreakdown::class)->filters())) {
            abort(404);
        }

        if ($this->statsProfileId === null && $this->statsListingId === null && $this->statsEmployerId === null) {
            abort(404);
        }

        $this->listFilter = $filter;
        $this->listOpen = true;
    }

    public function toggleActive(): void
    {
        $this->institution->is_active = ! $this->institution->is_active;
        $this->institution->save();

        if (! $this->institution->is_active && \Spatie\Permission\Models\Role::query()->where('name', Role::Institute->value)->where('guard_name', 'web')->exists()) {
            $officers = User::query()
                ->role(Role::Institute->value)
                ->where('institution_id', $this->institution->id)
                ->get();

            app(PortalNotifier::class)->send($officers, new PortalNotice(
                __('Campus deactivated'),
                __(':campus was deactivated. Students cannot register with this domain until a Super Admin activates it again.', [
                    'campus' => $this->institution->name,
                ]),
                route('institute.overview', absolute: false),
                __('Open the career office'),
            ));
        }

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
                'officers' => $this->officers(),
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
                'employerChoices' => $this->addEmployerOpen ? $this->employerChoices() : collect(),
                'employerBars' => $tab === 'employers' ? $this->employerBars() : [],
                'openings' => $tab === 'openings' ? $this->openingRows() : null,
                'openingBars' => $tab === 'openings' ? $this->openingBars() : [],
                'programs' => $tab === 'academics' ? $this->programs() : collect(),
                'sessions' => $tab === 'academics' ? $this->sessions() : collect(),
                'applicationStats' => $this->applicationStats(),
                'applicationList' => $this->applicationList(),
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
            ->get(['id', 'name', 'email', 'banned_at']);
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
                    'banned' => $profile->user?->banned_at !== null,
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

        $institutionId = $this->institution->id;

        return EmployerInstitution::query()
            ->where('institution_id', $institutionId)
            ->with([
                'employer' => function ($query) use ($institutionId): void {
                    $query->with('user')->withCount([
                        'jobApplications as campus_applications_count' => fn ($applications) => $applications->whereHas(
                            'studentProfile',
                            fn ($profile) => $profile->forInstitution($institutionId),
                        ),
                        'jobApplications as applications_count',
                    ]);
                },
            ])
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

    protected function employerChoices(): Collection
    {
        $term = trim($this->employerSearch);

        return Employer::query()
            ->with('user')
            ->where('approval_status', EmployerApprovalStatus::Approved)
            ->whereDoesntHave('collaborations', function ($collaboration): void {
                $collaboration->where('institution_id', $this->institution->id)
                    ->where('status', EmployerInstitutionStatus::Accepted);
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('company_name', 'like', $like)
                        ->orWhereHas('user', fn ($user) => $user->where('email', 'like', $like));
                });
            })
            ->orderBy('company_name')
            ->limit(12)
            ->get();
    }

    protected function campusProfile(int $profileId): StudentProfile
    {
        return StudentProfile::query()
            ->forInstitution($this->institution->id)
            ->with('user')
            ->whereKey($profileId)
            ->firstOrFail();
    }

    protected function campusListing(int $listingId): JobListing
    {
        return JobListing::query()
            ->where('posted_by_institution_id', $this->institution->id)
            ->whereKey($listingId)
            ->firstOrFail();
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function applicationStats(): ?array
    {
        if (! $this->statsOpen) {
            return null;
        }

        $breakdown = app(ApplicationBreakdown::class);

        if ($this->statsProfileId !== null) {
            $profile = $this->campusProfile($this->statsProfileId);

            return $breakdown->stats(
                JobApplication::query()->where('student_profile_id', $profile->id),
                $profile->user?->name ?: __('Student'),
                true,
            );
        }

        if ($this->statsListingId !== null) {
            $listing = $this->campusListing($this->statsListingId);

            return $breakdown->stats(
                JobApplication::query()->where('job_listing_id', $listing->id),
                $listing->title,
                false,
            );
        }

        if ($this->statsEmployerId !== null) {
            $employer = $this->campusEmployer($this->statsEmployerId);

            return $breakdown->stats(
                $this->campusEmployerApplications($employer->id),
                $employer->company_name,
                false,
                false,
            );
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function applicationList(): ?array
    {
        if (! $this->listOpen || $this->listFilter === null) {
            return null;
        }

        if (! array_key_exists($this->listFilter, app(ApplicationBreakdown::class)->filters())) {
            return null;
        }

        $breakdown = app(ApplicationBreakdown::class);

        if ($this->statsProfileId !== null) {
            $profile = $this->campusProfile($this->statsProfileId);

            return $breakdown->list(
                JobApplication::query()->where('student_profile_id', $profile->id),
                $this->listFilter,
            );
        }

        if ($this->statsListingId !== null) {
            $listing = $this->campusListing($this->statsListingId);

            return $breakdown->list(
                JobApplication::query()->where('job_listing_id', $listing->id),
                $this->listFilter,
            );
        }

        if ($this->statsEmployerId !== null) {
            $employer = $this->campusEmployer($this->statsEmployerId);

            return $breakdown->list(
                $this->campusEmployerApplications($employer->id),
                $this->listFilter,
                false,
            );
        }

        return null;
    }

    protected function campusEmployer(int $employerId): Employer
    {
        $linked = EmployerInstitution::query()
            ->where('institution_id', $this->institution->id)
            ->where('employer_id', $employerId)
            ->exists();

        if (! $linked) {
            abort(404);
        }

        return Employer::query()->whereKey($employerId)->firstOrFail();
    }

    protected function campusEmployerApplications(int $employerId): Builder
    {
        $institutionId = $this->institution->id;

        return JobApplication::query()
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
            ->whereHas('studentProfile', fn ($profile) => $profile->forInstitution($institutionId));
    }

    protected function campusCollaboration(int $collaborationId): EmployerInstitution
    {
        return EmployerInstitution::query()
            ->where('institution_id', $this->institution->id)
            ->whereKey($collaborationId)
            ->firstOrFail();
    }

    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $base = $base !== '' ? $base : 'institute';
        $slug = $base;
        $suffix = 2;

        while (Institution::query()->where('slug', $slug)->whereKeyNot($this->institution->id)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    protected function allowedTab(string $tab): bool
    {
        return in_array($tab, ['overview', 'students', 'employers', 'openings', 'academics'], true);
    }
}
