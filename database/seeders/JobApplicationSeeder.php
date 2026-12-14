<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Enums\DocumentsStatus;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use Illuminate\Database\Seeder;

class JobApplicationSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed applications in production.');

            return;
        }

        $students = StudentProfile::query()
            ->with('user')
            ->where('documents_status', DocumentsStatus::Approved)
            ->orderBy('id')
            ->get();

        $jobs = JobListing::query()
            ->where('scenario_key', 'like', 'demo-nup-%')
            ->where('is_published', true)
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

        $kurmi = $students->first(fn (StudentProfile $profile) => $profile->user?->email === 'n.kurmi@nup.ac.cy')
            ?? StudentProfile::query()->whereHas('user', fn ($query) => $query->where('email', 'n.kurmi@nup.ac.cy'))->first();

        $created = 0;

        foreach ($jobs->take(40) as $jobIndex => $job) {
            $pool = $students
                ->filter(function (StudentProfile $student) use ($job): bool {
                    if ($job->posted_by_institution_id === null) {
                        return true;
                    }

                    return (int) $student->institution_id === (int) $job->posted_by_institution_id;
                })
                ->values();

            if ($pool->isEmpty()) {
                continue;
            }

            $applicants = $jobIndex === 0 ? 18 : (3 + ($jobIndex % 5));

            for ($n = 0; $n < $applicants && $created < 280; $n++) {
                $student = $pool[($jobIndex * 7 + $n) % $pool->count()];
                $status = $statuses[($jobIndex + $n) % count($statuses)];

                $this->store($student, $job, $status, 'Available on the listed days.');
                $created++;
            }
        }

        if ($kurmi !== null) {
            $kurmiJobs = $jobs
                ->filter(fn (JobListing $job) => $job->posted_by_institution_id === null && $job->employer_id !== null)
                ->take(3);

            foreach ($kurmiJobs as $job) {
                $this->store($kurmi, $job, ApplicationStatus::Submitted, 'I can start after class on weekdays.');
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
    }

    protected function store(StudentProfile $student, JobListing $job, ApplicationStatus $status, string $note): void
    {
        $offer = in_array($status, [ApplicationStatus::Offered, ApplicationStatus::Accepted, ApplicationStatus::Declined], true);

        JobApplication::query()->updateOrCreate(
            [
                'student_profile_id' => $student->id,
                'job_listing_id' => $job->id,
            ],
            [
                'status' => $status,
                'note' => $note,
                'rejection_reason' => $status === ApplicationStatus::Rejected ? 'The hours clash with the class timetable.' : null,
                'offered_hours_per_week' => $offer ? 10 : null,
                'offer_starts_on' => $offer ? now()->addWeek()->toDateString() : null,
                'internship_awaiting_confirmation' => false,
                'viewed_at' => $status === ApplicationStatus::Submitted ? null : now()->subDays(2),
                'offered_at' => $offer ? now()->subDay() : null,
                'decided_at' => in_array($status, [ApplicationStatus::Accepted, ApplicationStatus::Declined, ApplicationStatus::Rejected], true) ? now() : null,
            ],
        );
    }
}
