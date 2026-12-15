<?php

namespace App\Livewire\Institute;

use App\Enums\ApplicationStatus;
use App\Enums\DocumentsStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use App\Support\Academic\SyncStudentLifecycle;
use App\Support\BusinessClock;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Students extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public bool $statsOpen = false;

    public ?int $statsProfileId = null;

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatsOpen(bool $open): void
    {
        if (! $open) {
            $this->statsProfileId = null;
        }
    }

    public function openApplicationStats(int $profileId): void
    {
        $profile = $this->profileForOfficer($profileId);

        if ($profile === null) {
            abort(404);
        }

        $this->statsProfileId = $profile->id;
        $this->statsOpen = true;
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $term = trim($this->search);

        $profiles = StudentProfile::query()
            ->with('user')
            ->withCount('jobApplications')
            ->forInstitution($institutionId)
            ->when($this->filter !== 'all', function ($query): void {
                $status = DocumentsStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $query->where('documents_status', $status);
                }
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('student_id', 'like', $like)
                        ->orWhereHas('user', function ($user) use ($like): void {
                            $user->where('name', 'like', $like)
                                ->orWhere('email', 'like', $like);
                        });
                });
            })
            ->latest()
            ->paginate($this->perPage);

        $lifecycle = app(SyncStudentLifecycle::class);
        $profiles->getCollection()->each(function (StudentProfile $profile) use ($lifecycle): void {
            $lifecycle->promoteIfFinished($profile);
        });

        return $this->portalView(
            'livewire.institute.students',
            'students',
            'Students',
            'Directory',
            [
                'profiles' => $profiles,
                'applicationStats' => $this->applicationStats($institutionId),
            ],
            'Career Office',
        );
    }

    /**
     * @return array{
     *     name: string,
     *     counts: list<array{label: string, value: int}>,
     *     current: list<array{title: string, company: string, detail: string, note: string|null, url: string|null}>,
     *     upcoming: list<array{title: string, company: string, detail: string, note: string|null, url: string|null}>
     * }|null
     */
    private function applicationStats(?int $institutionId): ?array
    {
        if (! $this->statsOpen || $this->statsProfileId === null) {
            return null;
        }

        $profile = $this->profileForOfficer($this->statsProfileId, $institutionId);

        if ($profile === null) {
            return null;
        }

        $raw = JobApplication::query()
            ->where('student_profile_id', $profile->id)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $count = function (ApplicationStatus $status) use ($raw): int {
            return (int) ($raw[$status->value] ?? 0);
        };

        $counts = [
            ['label' => __('Applied'), 'value' => (int) $raw->sum()],
            ['label' => __('Pending'), 'value' => $count(ApplicationStatus::Submitted) + $count(ApplicationStatus::Viewed)],
            ['label' => __('Shortlisted'), 'value' => $count(ApplicationStatus::Shortlisted)],
            ['label' => __('Offered'), 'value' => $count(ApplicationStatus::Offered)],
            ['label' => __('Accepted'), 'value' => $count(ApplicationStatus::Accepted)],
            ['label' => __('Rejected'), 'value' => $count(ApplicationStatus::Rejected)],
            ['label' => __('Declined'), 'value' => $count(ApplicationStatus::Declined)],
            ['label' => __('Withdrawn'), 'value' => $count(ApplicationStatus::Withdrawn)],
        ];

        $today = BusinessClock::todayDateString();
        $encoder = app(JobIdEncoder::class);

        $placements = JobApplication::query()
            ->with('jobListing')
            ->where('student_profile_id', $profile->id)
            ->where('status', ApplicationStatus::Accepted)
            ->whereHas('jobListing', function ($query) use ($today): void {
                $query->where(function ($inner) use ($today): void {
                    $inner->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today);
                });
            })
            ->orderBy('offer_starts_on')
            ->get()
            ->map(function (JobApplication $application) use ($encoder, $today): array {
                $listing = $application->jobListing;
                $startsOn = $application->offer_starts_on?->toDateString();
                $upcoming = $startsOn !== null && $startsOn > $today;
                $note = null;

                if ($application->internship_awaiting_confirmation) {
                    $note = __('Accepted — awaiting Career Office confirmation');
                } elseif ($upcoming) {
                    $note = __('Starts :date', ['date' => $application->offer_starts_on->format('j M Y')]);
                } elseif ($startsOn !== null) {
                    $note = __('Since :date', ['date' => $application->offer_starts_on->format('j M Y')]);
                }

                return [
                    'upcoming' => $upcoming,
                    'title' => $listing?->title ?? __('Placement'),
                    'company' => $listing?->company_name ?? '—',
                    'detail' => trim(implode(' · ', array_filter([
                        $listing?->roleKindLabel(),
                        __(':hours hrs/wk', ['hours' => $application->hoursTowardCap()]),
                        $listing?->location,
                    ]))),
                    'note' => $note,
                    'url' => $listing !== null
                        ? route('institute.vacancies.show', $encoder->encode($listing->id))
                        : null,
                ];
            });

        return [
            'name' => $profile->user?->name ?? __('Student'),
            'counts' => $counts,
            'current' => $placements->where('upcoming', false)->values()->all(),
            'upcoming' => $placements->where('upcoming', true)->values()->all(),
        ];
    }

    private function profileForOfficer(int $profileId, ?int $institutionId = null): ?StudentProfile
    {
        $institutionId ??= Auth::user()?->institution_id;

        return StudentProfile::query()
            ->with('user')
            ->forInstitution($institutionId)
            ->whereKey($profileId)
            ->first();
    }
}
