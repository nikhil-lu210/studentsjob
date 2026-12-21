<?php

namespace App\Livewire\Admin;

use App\Actions\Employer\ApproveEmployer;
use App\Actions\Employer\EndEmployerCollaboration;
use App\Actions\Employer\NotifyEmployerOfCollaboration;
use App\Actions\Employer\NotifyInstitutionStudentsOfPartner;
use App\Actions\Employer\RejectEmployer;
use App\Actions\Employer\SuspendEmployer;
use App\Enums\ApplicationStatus;
use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Notifications\PortalNotice;
use App\Support\Admin\ApplicationBreakdown;
use App\Support\Applications\ApplicationDecisionBrief;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Notifications\PortalNotifier;
use App\Support\Student\StudentStudySummary;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Url;
use Livewire\Component;

class EmployerShow extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public Employer $employer;

    #[Url(except: 'overview')]
    public string $tab = 'overview';

    public string $applicationFilter = 'all';

    public bool $applicationOpen = false;

    public bool $impersonateOpen = false;

    public ?int $applicationId = null;

    public bool $statsOpen = false;

    public ?int $statsListingId = null;

    public ?int $statsInstitutionId = null;

    public bool $listOpen = false;

    public ?string $listFilter = null;

    public bool $editOpen = false;

    public string $editName = '';

    public string $editRegistration = '';

    public string $editPhone = '';

    public bool $addInstituteOpen = false;

    public string $instituteSearch = '';

    public bool $endOpen = false;

    public ?int $endCollaborationId = null;

    public string $endReason = '';

    public bool $decisionOpen = false;

    public string $decision = 'suspend';

    public string $decisionReason = '';

    public function mount(Employer $employer): void
    {
        $this->employer = $employer;
        if (! in_array($this->tab, ['overview', 'institutes', 'openings', 'applications'], true)) {
            $this->tab = 'overview';
        }
    }

    public function showTab(string $tab): void
    {
        $this->tab = in_array($tab, ['overview', 'institutes', 'openings', 'applications'], true) ? $tab : 'overview';
        $this->search = '';
        $this->addInstituteOpen = false;
        $this->resetPage();
    }

    public function updatedApplicationFilter(): void
    {
        $this->resetPage();
    }

    public function openApplication(int $applicationId): void
    {
        $application = JobApplication::query()
            ->whereKey($applicationId)
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $this->employer->id))
            ->firstOrFail();

        $this->applicationId = $application->id;
        $this->applicationOpen = true;
    }

    public function updatedStatsOpen(bool $open): void
    {
        if (! $open) {
            $this->statsListingId = null;
            $this->statsInstitutionId = null;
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

    public function openListingApplications(int $listingId, bool $hired = false): void
    {
        $this->employerListing($listingId);
        $this->statsListingId = $listingId;
        $this->statsInstitutionId = null;
        $this->listFilter = $hired ? 'accepted' : null;
        $this->listOpen = $hired;
        $this->statsOpen = true;
    }

    public function openCampusApplications(int $institutionId, bool $hired = false): void
    {
        $institution = $this->partnerCampus($institutionId);
        $this->statsInstitutionId = $institution->id;
        $this->statsListingId = null;
        $this->listFilter = $hired ? 'accepted' : null;
        $this->listOpen = $hired;
        $this->statsOpen = true;
    }

    public function openApplicationList(string $filter): void
    {
        if (($this->statsListingId === null && $this->statsInstitutionId === null) || ! array_key_exists($filter, app(ApplicationBreakdown::class)->filters())) {
            abort(404);
        }

        $this->listFilter = $filter;
        $this->listOpen = true;
    }

    public function openEdit(): void
    {
        $this->editName = $this->employer->company_name;
        $this->editRegistration = (string) $this->employer->registration_id;
        $this->editPhone = (string) $this->employer->phone;
        $this->resetErrorBag();
        $this->editOpen = true;
    }

    public function saveEmployer(): void
    {
        $this->validate([
            'editName' => ['required', 'string', 'max:255'],
            'editRegistration' => ['required', 'string', 'max:255'],
            'editPhone' => ['nullable', 'string', 'max:50'],
        ]);

        $this->employer->fill([
            'company_name' => trim($this->editName),
            'registration_id' => trim($this->editRegistration),
            'phone' => trim($this->editPhone) !== '' ? trim($this->editPhone) : null,
        ])->save();

        $this->editOpen = false;
        $this->toast(__('Employer updated.'));
    }

    public function approve(ApproveEmployer $action): void
    {
        $action->handle($this->employer, Auth::user());
        $this->employer->refresh();
        $this->toast(__('Employer approved.'));
    }

    public function openDecision(string $decision): void
    {
        $this->decision = $decision === 'reject' ? 'reject' : 'suspend';
        $this->decisionReason = '';
        $this->resetErrorBag();
        $this->decisionOpen = true;
    }

    public function decide(SuspendEmployer $suspend, RejectEmployer $reject): void
    {
        try {
            if ($this->decision === 'reject') {
                $reject->handle($this->employer, Auth::user(), $this->decisionReason);
                $message = __('Employer rejected.');
            } else {
                $suspend->handle($this->employer, Auth::user(), $this->decisionReason);
                $message = __('Employer suspended. Live listings unpublished.');
            }
        } catch (ValidationException $exception) {
            $text = collect($exception->errors())->flatten()->first();
            $this->addError('decisionReason', is_string($text) ? $text : __('A reason is required.'));

            return;
        }

        $this->employer->refresh();
        $this->decisionOpen = false;
        $this->toast($message);
    }

    public function banAccount(PlainTextSanitizer $sanitizer, PortalNotifier $notifier): void
    {
        $user = $this->employer->user;
        if ($user === null || $user->id === Auth::id() || $user->hasRole(Role::Superadmin->value)) {
            abort(403);
        }

        $reason = $sanitizer->clean($this->decisionReason);
        if (mb_strlen($reason) < 5) {
            $this->decision = 'ban';
            $this->decisionOpen = true;
            throw ValidationException::withMessages([
                'decisionReason' => __('A reason of at least 5 characters is required.'),
            ]);
        }

        $user->banned_at = now();
        $user->save();
        DB::table('sessions')->where('user_id', $user->id)->delete();

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['reason' => $reason, 'employer_id' => $this->employer->id])
            ->log('employer.user.banned');

        $notifier->send($user, new PortalNotice(
            __('Account suspended'),
            __('Your account was suspended. :reason', ['reason' => $reason]),
            '/login',
            __('Sign in'),
        ));

        $this->decisionOpen = false;
        $this->toast(__('Account banned. They can no longer sign in.'));
    }

    public function openBan(): void
    {
        $this->decision = 'ban';
        $this->decisionReason = '';
        $this->resetErrorBag();
        $this->decisionOpen = true;
    }

    public function unbanAccount(PortalNotifier $notifier): void
    {
        $user = $this->employer->user;
        if ($user === null) {
            abort(404);
        }

        $user->banned_at = null;
        $user->save();

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['employer_id' => $this->employer->id])
            ->log('employer.user.unbanned');

        $notifier->send($user, new PortalNotice(
            __('Account restored'),
            __('Your account can sign in again.'),
            '/login',
            __('Sign in'),
        ));

        $this->toast(__('Account restored.'));
    }

    public function openAddInstitute(): void
    {
        if (! $this->employer->isApproved()) {
            $this->toast(__('Approve the employer before adding a campus.'));

            return;
        }

        $this->tab = 'institutes';
        $this->instituteSearch = '';
        $this->addInstituteOpen = true;
    }

    public function startCollaboration(int $institutionId): void
    {
        if (! $this->employer->isApproved()) {
            $this->toast(__('Approve the employer before adding a campus.'));

            return;
        }

        $institution = Institution::query()->whereKey($institutionId)->where('is_active', true)->firstOrFail();
        $collaboration = EmployerInstitution::query()->firstOrNew([
            'employer_id' => $this->employer->id,
            'institution_id' => $institution->id,
        ]);

        if ($collaboration->exists && $collaboration->status === EmployerInstitutionStatus::Accepted) {
            $this->toast(__('This campus is already a partner.'));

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
                'employer_id' => $this->employer->id,
                'institution_id' => $institution->id,
            ])
            ->log('employer.collaboration.started');

        $this->employer->loadMissing('user');
        app(NotifyEmployerOfCollaboration::class)->started($this->employer, $institution);
        app(NotifyInstitutionStudentsOfPartner::class)->handle($this->employer, $institution);

        $this->toast(__('Collaboration started.'));
    }

    public function openEndCollaboration(int $collaborationId): void
    {
        $this->collaboration($collaborationId);
        $this->endCollaborationId = $collaborationId;
        $this->endReason = '';
        $this->resetErrorBag();
        $this->endOpen = true;
    }

    public function endCollaboration(EndEmployerCollaboration $action): void
    {
        $collaboration = $this->collaboration((int) $this->endCollaborationId);

        try {
            $action->handle($collaboration, Auth::user(), $this->endReason);
        } catch (ValidationException $exception) {
            $text = collect($exception->errors())->flatten()->first();
            $this->addError('endReason', is_string($text) ? $text : __('Could not end this collaboration.'));

            return;
        }

        $this->endOpen = false;
        $this->toast(__('Collaboration ended.'));
    }

    public function render()
    {
        $this->employer->loadMissing('user');
        $tab = in_array($this->tab, ['overview', 'institutes', 'openings', 'applications'], true) ? $this->tab : 'overview';

        return $this->portalView(
            'livewire.admin.employer-show',
            'employers',
            'Employers',
            $this->employer->company_name,
            [
                'employer' => $this->employer,
                'tab' => $tab,
                'partnerCount' => EmployerInstitution::query()
                    ->where('employer_id', $this->employer->id)
                    ->where('status', EmployerInstitutionStatus::Accepted)
                    ->count(),
                'openingCount' => JobListing::query()->where('employer_id', $this->employer->id)->count(),
                'applicationCount' => JobApplication::query()
                    ->whereHas('jobListing', fn ($query) => $query->where('employer_id', $this->employer->id))
                    ->count(),
                'outcomeBars' => $tab === 'overview' ? $this->outcomeBars() : [],
                'openingBars' => $tab === 'overview' ? $this->openingBars() : [],
                'collaborationBars' => $tab === 'overview' ? $this->collaborationBars() : [],
                'collaborations' => $tab === 'institutes' ? $this->collaborations() : null,
                'instituteChoices' => $this->addInstituteOpen ? $this->instituteChoices() : collect(),
                'openings' => $tab === 'openings' ? $this->openings() : null,
                'applications' => $tab === 'applications' ? $this->applications() : null,
                'encoder' => app(JobIdEncoder::class),
                'selectedApplication' => $this->selectedApplication(),
                'applicationBrief' => $this->applicationBrief(),
                'applicationStats' => $this->applicationStats(),
                'applicationList' => $this->applicationList(),
            ],
            'Super Admin',
        );
    }

    /**
     * @return list<array{label: string, value: int, color: string}>
     */
    protected function outcomeBars(): array
    {
        $counts = JobApplication::query()
            ->whereHas('jobListing', fn ($query) => $query->where('employer_id', $this->employer->id))
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            ['label' => __('No result'), 'value' => (int) ($counts[ApplicationStatus::Submitted->value] ?? 0), 'color' => '#d97706'],
            ['label' => __('Viewed'), 'value' => (int) ($counts[ApplicationStatus::Viewed->value] ?? 0), 'color' => '#0891b2'],
            ['label' => __('Shortlisted'), 'value' => (int) ($counts[ApplicationStatus::Shortlisted->value] ?? 0), 'color' => '#7c3aed'],
            ['label' => __('Offered'), 'value' => (int) ($counts[ApplicationStatus::Offered->value] ?? 0), 'color' => '#db2777'],
            ['label' => __('Hired'), 'value' => (int) ($counts[ApplicationStatus::Accepted->value] ?? 0), 'color' => '#16a34a'],
            ['label' => __('Rejected'), 'value' => (int) ($counts[ApplicationStatus::Rejected->value] ?? 0), 'color' => '#dc2626'],
            ['label' => __('Declined'), 'value' => (int) ($counts[ApplicationStatus::Declined->value] ?? 0), 'color' => '#64748b'],
            ['label' => __('Withdrawn'), 'value' => (int) ($counts[ApplicationStatus::Withdrawn->value] ?? 0), 'color' => '#78716c'],
            ['label' => __('Left'), 'value' => (int) ($counts[ApplicationStatus::Left->value] ?? 0), 'color' => '#57534e'],
        ];
    }

    /**
     * @return list<array{label: string, value: int, color: string}>
     */
    protected function openingBars(): array
    {
        $counts = JobListing::query()
            ->where('employer_id', $this->employer->id)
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

    /**
     * @return list<array{label: string, value: int, color: string}>
     */
    protected function collaborationBars(): array
    {
        $counts = EmployerInstitution::query()
            ->where('employer_id', $this->employer->id)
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

    protected function collaborations()
    {
        $term = trim($this->search);

        $rows = EmployerInstitution::query()
            ->where('employer_id', $this->employer->id)
            ->with('institution')
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->whereHas('institution', fn ($institution) => $institution->where('name', 'like', $like)->orWhere('domain', 'like', $like));
            })
            ->orderBy('status')
            ->latest('id')
            ->paginate($this->perPage);

        $ids = $rows->getCollection()->pluck('institution_id')->filter()->unique()->values()->all();
        $tallies = $this->campusApplicationTallies($ids);
        $total = JobApplication::query()
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $this->employer->id))
            ->count();

        $rows->getCollection()->each(function (EmployerInstitution $row) use ($tallies, $total): void {
            $row->setAttribute('campus_applications_count', $tallies[(int) $row->institution_id] ?? 0);
            $row->setAttribute('applications_count', $total);
        });

        return $rows;
    }

    /**
     * @param  list<int>  $institutionIds
     * @return array<int, int>
     */
    protected function campusApplicationTallies(array $institutionIds): array
    {
        $institutionIds = array_map('intval', $institutionIds);

        if ($institutionIds === []) {
            return [];
        }

        $tallies = [];
        $applications = JobApplication::query()
            ->with('studentProfile.user')
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $this->employer->id))
            ->whereHas('studentProfile', function ($profile) use ($institutionIds): void {
                $profile->whereIn('institution_id', $institutionIds)
                    ->orWhereHas('user', fn ($user) => $user->whereIn('institution_id', $institutionIds));
            })
            ->get(['id', 'status', 'student_profile_id']);

        foreach ($applications as $application) {
            $profile = $application->studentProfile;
            $matched = array_unique(array_filter([
                $profile?->institution_id,
                $profile?->user?->institution_id,
            ]));

            foreach ($matched as $campusId) {
                $campusId = (int) $campusId;

                if (! in_array($campusId, $institutionIds, true)) {
                    continue;
                }

                $tallies[$campusId] = ($tallies[$campusId] ?? 0) + 1;
            }
        }

        return $tallies;
    }

    protected function instituteChoices(): Collection
    {
        $term = trim($this->instituteSearch);

        return Institution::query()
            ->where('is_active', true)
            ->whereDoesntHave('employerCollaborations', function ($collaboration): void {
                $collaboration->where('employer_id', $this->employer->id)
                    ->where('status', EmployerInstitutionStatus::Accepted);
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('name', 'like', $like)->orWhere('domain', 'like', $like);
                });
            })
            ->orderBy('name')
            ->limit(12)
            ->get();
    }

    protected function applications()
    {
        $term = trim($this->search);

        $applications = JobApplication::query()
            ->with(['studentProfile.user.roles', 'studentProfile.program', 'studentProfile.institution', 'studentProfile.academicSession', 'jobListing'])
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $this->employer->id))
            ->when($this->applicationFilter === 'pending', function ($query): void {
                $query->whereIn('status', [
                    ApplicationStatus::Submitted,
                    ApplicationStatus::Viewed,
                    ApplicationStatus::Shortlisted,
                ]);
            })
            ->when(! in_array($this->applicationFilter, ['all', 'pending'], true), function ($query): void {
                $status = ApplicationStatus::tryFrom($this->applicationFilter);
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->whereHas('studentProfile.user', fn ($user) => $user->where('name', 'like', $like))
                        ->orWhereHas('studentProfile', fn ($profile) => $profile->where('student_id', 'like', $like))
                        ->orWhereHas('jobListing', fn ($listing) => $listing->where('title', 'like', $like));
                });
            })
            ->latest()
            ->paginate($this->perPage);

        $summary = app(StudentStudySummary::class);
        $applications->getCollection()->each(function (JobApplication $application) use ($summary): void {
            $study = $summary->forProfile($application->studentProfile);
            $institution = $application->studentProfile?->institution;
            $study['institutionUrl'] = $institution ? route('admin.institutes.show', $institution) : null;
            $application->setAttribute('study', $study);
        });

        return $applications;
    }

    protected function selectedApplication(): ?JobApplication
    {
        if (! $this->applicationOpen || $this->applicationId === null) {
            return null;
        }

        return JobApplication::query()
            ->with(['studentProfile.user', 'studentProfile.institution', 'jobListing'])
            ->whereKey($this->applicationId)
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $this->employer->id))
            ->first();
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function applicationBrief(): ?array
    {
        $application = $this->selectedApplication();

        if ($application === null) {
            return null;
        }

        return app(ApplicationDecisionBrief::class)->for($application, false);
    }

    protected function openings()
    {
        $term = trim($this->search);

        return JobListing::query()
            ->where('employer_id', $this->employer->id)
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

    protected function employerListing(int $listingId): JobListing
    {
        return JobListing::query()
            ->where('employer_id', $this->employer->id)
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

        if ($this->statsListingId !== null) {
            $listing = $this->employerListing($this->statsListingId);

            return app(ApplicationBreakdown::class)->stats(
                JobApplication::query()->where('job_listing_id', $listing->id),
                $listing->title,
                false,
            );
        }

        if ($this->statsInstitutionId !== null) {
            $institution = $this->partnerCampus($this->statsInstitutionId);

            return app(ApplicationBreakdown::class)->stats(
                $this->campusApplications($institution->id),
                $institution->name,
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

        if ($this->statsListingId !== null) {
            $listing = $this->employerListing($this->statsListingId);

            return app(ApplicationBreakdown::class)->list(
                JobApplication::query()->where('job_listing_id', $listing->id),
                $this->listFilter,
            );
        }

        if ($this->statsInstitutionId !== null) {
            $institution = $this->partnerCampus($this->statsInstitutionId);

            return app(ApplicationBreakdown::class)->list(
                $this->campusApplications($institution->id),
                $this->listFilter,
                false,
            );
        }

        return null;
    }

    protected function partnerCampus(int $institutionId): Institution
    {
        $linked = EmployerInstitution::query()
            ->where('employer_id', $this->employer->id)
            ->where('institution_id', $institutionId)
            ->exists();

        if (! $linked) {
            abort(404);
        }

        return Institution::query()->whereKey($institutionId)->firstOrFail();
    }

    protected function campusApplications(int $institutionId): Builder
    {
        return JobApplication::query()
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $this->employer->id))
            ->whereHas('studentProfile', fn ($profile) => $profile->forInstitution($institutionId));
    }

    protected function collaboration(int $id): EmployerInstitution
    {
        return EmployerInstitution::query()
            ->where('employer_id', $this->employer->id)
            ->whereKey($id)
            ->firstOrFail();
    }
}
