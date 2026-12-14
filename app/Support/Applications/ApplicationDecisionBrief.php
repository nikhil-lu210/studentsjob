<?php

namespace App\Support\Applications;

use App\Enums\Role;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Support\Academic\FindValidProgramRoutine;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\BusinessClock;
use App\Support\Student\StudentWorkAllowance;
use Illuminate\Support\Str;

class ApplicationDecisionBrief
{
    public function __construct(
        protected ResolveStudentSemester $semesters,
        protected FindValidProgramRoutine $routines,
        protected StudentWorkAllowance $allowance,
        protected ActivePlatformHours $platformHours,
    ) {}

    /**
     * @return array{
     *   semester: string,
     *   hours: string,
     *   hours_over_cap: bool,
     *   role_schedule: string,
     *   classes: list<string>,
     *   classes_note: string|null,
     *   files: list<array{label: string, url: string|null}>,
     *   experience: list<string>,
     *   experience_note: string|null
     * }
     */
    public function for(JobApplication $application, bool $hideRooms = false): array
    {
        $application->loadMissing([
            'studentProfile.user',
            'studentProfile.program',
            'studentProfile.experiences',
            'jobListing',
        ]);

        $profile = $application->studentProfile;
        $listing = $application->jobListing;
        $user = $profile?->user;
        $today = BusinessClock::now()->startOfDay();
        $resolution = $profile ? $this->semesters->forProfile($profile, $today) : null;

        return [
            'semester' => $this->semesterLabel($user?->hasRole(Role::Alumni->value) ?? false, $resolution),
            'hours' => $this->hoursLine($profile, $listing, $application->id),
            'hours_over_cap' => $this->overCap($profile, $listing, $application->id),
            'role_schedule' => $this->roleSchedule($listing),
            'classes' => $this->classes($profile, $hideRooms),
            'classes_note' => $this->classesNote($user?->hasRole(Role::Alumni->value) ?? false, $resolution, $profile),
            'files' => $this->files($profile),
            'experience' => $this->experienceLines($profile),
            'experience_note' => $profile?->has_no_job_experience
                ? __('No work experience reported.')
                : ($profile === null || $profile->experiences->isEmpty() ? __('No experience listed.') : null),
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

    protected function hoursLine(?StudentProfile $profile, ?JobListing $listing, int $applicationId): string
    {
        $jobHours = (int) ($listing?->scheduled_hours_per_week ?? 0);
        $user = $profile?->user;
        $resolved = $this->allowance->resolve($user);

        if ($resolved['unlimited']) {
            return __('No weekly hour cap. This role is :hours h / week.', ['hours' => $jobHours]);
        }

        $placed = $profile ? $this->platformHours->forProfile($profile, $applicationId) : 0;

        return __('Allowed :cap h / week. Already placed: :placed h. This role: :hours h.', [
            'cap' => $resolved['max_hours'],
            'placed' => $placed,
            'hours' => $jobHours,
        ]);
    }

    protected function overCap(?StudentProfile $profile, ?JobListing $listing, int $applicationId): bool
    {
        $user = $profile?->user;
        $resolved = $this->allowance->resolve($user);

        if ($resolved['unlimited'] || $profile === null) {
            return false;
        }

        $placed = $this->platformHours->forProfile($profile, $applicationId);
        $jobHours = (int) ($listing?->scheduled_hours_per_week ?? 0);

        return ($placed + $jobHours) > $resolved['max_hours'];
    }

    protected function roleSchedule(?JobListing $listing): string
    {
        if ($listing === null) {
            return '—';
        }

        $days = collect($listing->work_days ?? [])
            ->filter(fn ($day) => is_string($day) && $day !== '')
            ->implode(', ');
        $start = $this->clock($listing->work_starts_at);
        $end = $this->clock($listing->work_ends_at);
        $time = $start !== '' && $end !== '' ? $start.'–'.$end : '';

        $parts = array_values(array_filter([$days, $time, $listing->location]));

        return $parts === [] ? __('Days and times are not set on this role.') : implode(' · ', $parts);
    }

    /**
     * @return list<string>
     */
    protected function classes(?StudentProfile $profile, bool $hideRooms): array
    {
        if ($profile === null) {
            return [];
        }

        return $this->routines->slotsForProfile($profile, BusinessClock::now()->startOfDay())
            ->sortBy(fn ($slot) => $slot->day.' '.$slot->start_time)
            ->map(function ($slot) use ($hideRooms): string {
                $when = $slot->day.' '.$this->clock($slot->start_time).'–'.$this->clock($slot->end_time);
                $title = $slot->displayTitle();
                $room = ! $hideRooms && filled($slot->location) ? ' · '.$slot->location : '';

                return trim($when.' '.$title.$room);
            })
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>|null  $resolution
     */
    protected function classesNote(bool $alumni, ?array $resolution, ?StudentProfile $profile): ?string
    {
        if ($profile === null) {
            return null;
        }

        if ($this->classes($profile, true) !== []) {
            return null;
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
    protected function files(?StudentProfile $profile): array
    {
        $kinds = [
            'cv' => __('CV'),
            'certificate' => __('Certificates'),
            'transcript' => __('Transcript'),
        ];

        return collect($kinds)->map(function (string $label, string $kind) use ($profile): array {
            $path = $profile?->documentPath($kind);

            return [
                'label' => $label,
                'url' => filled($path)
                    ? route('staff.documents.download', ['studentProfile' => $profile, 'kind' => $kind])
                    : null,
            ];
        })->values()->all();
    }

    /**
     * @return list<string>
     */
    protected function experienceLines(?StudentProfile $profile): array
    {
        if ($profile === null || $profile->has_no_job_experience) {
            return [];
        }

        return $profile->experiences
            ->take(3)
            ->map(fn ($experience): string => trim($experience->title.' · '.$experience->employer_name))
            ->filter()
            ->values()
            ->all();
    }

    protected function clock(mixed $value): string
    {
        $text = Str::substr(trim((string) $value), 0, 5);

        return preg_match('/^\d{2}:\d{2}$/', $text) === 1 ? $text : '';
    }
}
