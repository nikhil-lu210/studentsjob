<?php

namespace App\Livewire\Employer;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use App\Support\Academic\FindValidProgramRoutine;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\BusinessClock;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentWorkAllowance;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

class CandidateShow extends Component
{
    use InteractsWithPortal;

    public StudentProfile $profile;

    public function mount(StudentProfile $profile): void
    {
        $employerId = Auth::user()?->employer?->id;

        abort_unless(
            $employerId && StudentProfile::query()->appliedToEmployer($employerId)->whereKey($profile->id)->exists(),
            404,
        );

        $this->profile = $profile;
    }

    public function render()
    {
        $employerId = Auth::user()?->employer?->id;
        $profile = $this->profile->load([
            'user.roles',
            'program',
            'academicSession',
            'institution',
            'educations',
            'experiences',
            'skills',
        ]);

        $today = BusinessClock::now()->startOfDay();
        $alumni = $profile->user?->hasRole(Role::Alumni->value) ?? false;
        $resolution = app(ResolveStudentSemester::class)->forProfile($profile, $today);
        $allowance = app(StudentWorkAllowance::class)->resolve($profile->user);
        $hired = $this->activeHire($profile, $employerId);

        $applications = JobApplication::query()
            ->where('student_profile_id', $profile->id)
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
            ->with('jobListing')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(function (JobApplication $application): array {
                $listing = $application->jobListing;
                $facts = array_values(array_filter([
                    $listing?->roleKindLabel(),
                    $listing?->scheduled_hours_per_week
                        ? __(':hours hrs/wk', ['hours' => $listing->scheduled_hours_per_week])
                        : null,
                ]));

                return [
                    'title' => $listing?->title ?? '—',
                    'url' => $listing
                        ? route('employer.jobs.show', app(JobIdEncoder::class)->encode($listing->id))
                        : null,
                    'status' => strtoupper($application->status?->label() ?? '—'),
                    'facts' => implode(' · ', $facts),
                    'applied_at' => $application->created_at
                        ? $application->created_at->timezone(config('app.business_timezone'))->format('j M Y, H:i')
                        : '—',
                    'starts_on' => $application->status === ApplicationStatus::Accepted && $application->offer_starts_on
                        ? ($application->offer_starts_on->toDateString() <= BusinessClock::todayDateString()
                            ? __('Joined :date', ['date' => $application->offer_starts_on->format('j M Y')])
                            : __('Starts :date', ['date' => $application->offer_starts_on->format('j M Y')]))
                        : null,
                ];
            })
            ->all();

        return $this->portalView(
            'livewire.employer.candidate-show',
            'candidates',
            'Candidates',
            $profile->user?->name ?? __('Student'),
            [
                'profile' => $profile,
                'semesterLabel' => $this->semesterLabel($alumni, $resolution),
                'hoursLabel' => $allowance['unlimited']
                    ? __('No weekly cap')
                    : __(':hours hrs/wk', ['hours' => $allowance['max_hours']]),
                'classes' => $this->classes($profile, $today),
                'classesNote' => $this->classesNote($alumni, $resolution, $profile),
                'applications' => $applications,
                'files' => $this->files($profile),
                'revealContact' => $hired !== null,
                'hireLabel' => $hired === null
                    ? __('Not hired')
                    : ($hired['started'] ? __('Hired') : __('Starting soon')),
                'hireDetail' => $hired,
            ],
            'Employer Portal',
        );
    }

    /**
     * @return array{title: string, url: string|null, when: string|null, started: bool}|null
     */
    protected function activeHire(StudentProfile $profile, ?int $employerId): ?array
    {
        if ($employerId === null) {
            return null;
        }

        $today = BusinessClock::todayDateString();
        $application = JobApplication::query()
            ->where('student_profile_id', $profile->id)
            ->where('status', ApplicationStatus::Accepted)
            ->whereHas('jobListing', function ($listing) use ($employerId, $today): void {
                $listing->where('employer_id', $employerId)
                    ->where(function ($ends) use ($today): void {
                        $ends->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today);
                    });
            })
            ->with('jobListing')
            ->orderBy('offer_starts_on')
            ->first();

        if ($application === null) {
            return null;
        }

        $start = $application->offer_starts_on?->toDateString();

        return [
            'title' => $application->jobListing?->title ?? '—',
            'url' => $application->jobListing
                ? route('employer.jobs.show', app(JobIdEncoder::class)->encode($application->jobListing->id))
                : null,
            'when' => $application->offer_starts_on?->format('j M Y'),
            'started' => $start === null || $start <= $today,
        ];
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

    /**
     * @return list<string>
     */
    protected function classes(StudentProfile $profile, CarbonInterface $today): array
    {
        return app(FindValidProgramRoutine::class)
            ->slotsForProfile($profile, $today)
            ->sortBy(fn ($slot) => $slot->day.' '.$slot->start_time)
            ->map(function ($slot): string {
                $when = $slot->day.' '.$this->clock($slot->start_time).'–'.$this->clock($slot->end_time);

                return trim($when.' '.$slot->displayTitle());
            })
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>|null  $resolution
     */
    protected function classesNote(bool $alumni, ?array $resolution, StudentProfile $profile): string
    {
        if ($this->classes($profile, BusinessClock::now()->startOfDay()) !== []) {
            return '';
        }

        if ($alumni || ($resolution['reason'] ?? null) === 'after_program_end') {
            return __('Alumni. There is no class routine.');
        }

        if ($resolution['is_last_no_classes'] ?? false) {
            return __('Thesis semester. There are no classes.');
        }

        if ($resolution['is_teaching'] ?? false) {
            return __('No published class routine for this semester.');
        }

        return __('No class routine for the current period.');
    }

    /**
     * @return list<array{label: string, url: string|null}>
     */
    protected function files(StudentProfile $profile): array
    {
        $kinds = [
            'cv' => __('CV'),
            'certificate' => __('Certificates'),
            'transcript' => __('Transcript'),
        ];

        return collect($kinds)->map(function (string $label, string $kind) use ($profile): array {
            $path = $profile->documentPath($kind);

            return [
                'label' => $label,
                'url' => filled($path)
                    ? route('staff.documents.download', ['studentProfile' => $profile, 'kind' => $kind])
                    : null,
            ];
        })->values()->all();
    }

    protected function clock(mixed $value): string
    {
        $text = Str::substr(trim((string) $value), 0, 5);

        return preg_match('/^\d{2}:\d{2}$/', $text) === 1 ? $text : '';
    }
}
