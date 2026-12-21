<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Enums\ComplianceOutcome;
use App\Enums\DocumentsStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\EmploymentType;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Support\Academic\FindValidProgramRoutine;
use App\Support\Compliance\ComplianceChecker;
use App\Support\Student\StudentCanApply;
use App\Support\Student\StudentWorkAllowance;
use Illuminate\Database\Seeder;

class JobApplicationSeeder extends Seeder
{
    public const PER_VACANCY = 5;

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed applications in production.');

            return;
        }

        JobApplication::query()->delete();

        $students = StudentProfile::query()
            ->with('user')
            ->where('documents_status', DocumentsStatus::Approved)
            ->orderBy('id')
            ->get();

        $jobs = JobListing::query()
            ->where('is_published', true)
            ->where('is_student_eligible', true)
            ->where(function ($query): void {
                $query->whereNull('ends_on')->orWhereDate('ends_on', '>=', now()->toDateString());
            })
            ->orderBy('id')
            ->get();

        if ($students->isEmpty() || $jobs->isEmpty()) {
            return;
        }

        $statuses = [
            ApplicationStatus::Submitted,
            ApplicationStatus::Viewed,
            ApplicationStatus::Shortlisted,
            ApplicationStatus::Offered,
            ApplicationStatus::Accepted,
            ApplicationStatus::Declined,
            ApplicationStatus::Rejected,
        ];

        $created = 0;
        $skipped = 0;

        foreach ($jobs as $jobIndex => $job) {
            $pool = $students
                ->filter(function (StudentProfile $student) use ($job): bool {
                    if ($job->posted_by_institution_id !== null) {
                        return (int) $student->institution_id === (int) $job->posted_by_institution_id;
                    }

                    if ($job->employer_id === null) {
                        return true;
                    }

                    return $job->employer?->collaborations()
                        ->where('institution_id', $student->institution_id)
                        ->where('status', EmployerInstitutionStatus::Accepted)
                        ->exists() ?? false;
                })
                ->values();

            if ($pool->isEmpty()) {
                continue;
            }

            $made = 0;
            $start = ($jobIndex * 2) % $pool->count();

            for ($attempt = 0; $attempt < $pool->count() && $made < self::PER_VACANCY; $attempt++) {
                $student = $pool[($start + $attempt) % $pool->count()];
                $status = $statuses[$made % count($statuses)];

                if ($this->storeIfAllowed($student, $job, $status)) {
                    $made++;
                    $created++;
                } else {
                    $skipped++;
                }
            }
        }

        $sample = $jobs->first();

        if ($sample !== null) {
            $hired = JobApplication::query()
                ->where('job_listing_id', $sample->id)
                ->where('status', ApplicationStatus::Accepted)
                ->count();

            if ($hired > 0) {
                $sample->update(['positions_to_fill' => $hired]);
            }
        }

        $this->command?->info('Seeded '.$created.' applications that pass the timetable and compliance checks. Skipped '.$skipped.' that would be refused.');
    }

    protected function storeIfAllowed(StudentProfile $student, JobListing $job, ApplicationStatus $status): bool
    {
        $user = $student->user;

        if ($user === null || ! StudentCanApply::check($user)) {
            return false;
        }

        if (app(StudentWorkAllowance::class)->denialReason($user, $job) !== null) {
            return false;
        }

        $on = $job->starts_on ?? now();
        $routines = app(FindValidProgramRoutine::class);

        if ($routines->teachingRequiresPublishedRoutine($student, $on) && $routines->forProfile($student, $on) === null) {
            return false;
        }

        $checker = app(ComplianceChecker::class);
        $apply = $checker->evaluate($student, $job);

        if ($apply->outcome === ComplianceOutcome::Block) {
            return false;
        }

        if ($status === ApplicationStatus::Accepted) {
            $hired = JobApplication::query()
                ->where('job_listing_id', $job->id)
                ->where('status', ApplicationStatus::Accepted)
                ->count();

            if ($hired >= (int) ($job->positions_to_fill ?: 1)) {
                $status = ApplicationStatus::Shortlisted;
            }
        }

        $offer = in_array($status, [ApplicationStatus::Offered, ApplicationStatus::Accepted, ApplicationStatus::Declined], true);
        $hours = min(10, (int) $job->scheduled_hours_per_week);

        if ($offer) {
            $accept = $checker->evaluate($student, $job, $hours);

            if ($accept->outcome === ComplianceOutcome::Block) {
                $status = ApplicationStatus::Shortlisted;
                $offer = false;
            }
        }

        JobApplication::query()->updateOrCreate(
            [
                'student_profile_id' => $student->id,
                'job_listing_id' => $job->id,
            ],
            [
                'status' => $status,
                'note' => 'Available on the listed days.',
                'rejection_reason' => $status === ApplicationStatus::Rejected
                    ? 'The employer chose another applicant.'
                    : null,
                'offered_hours_per_week' => $offer ? $hours : null,
                'offer_starts_on' => $offer ? now()->addWeek()->toDateString() : null,
                'internship_awaiting_confirmation' => $status === ApplicationStatus::Accepted
                    && $job->employment_type === EmploymentType::Internship,
                'viewed_at' => $status === ApplicationStatus::Submitted ? null : now()->subDays(2),
                'offered_at' => $offer ? now()->subDay() : null,
                'decided_at' => in_array($status, [ApplicationStatus::Accepted, ApplicationStatus::Declined, ApplicationStatus::Rejected], true) ? now() : null,
            ],
        );

        return true;
    }
}
