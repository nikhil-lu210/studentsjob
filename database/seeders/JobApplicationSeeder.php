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
            $applicants = $jobIndex === 0 ? 18 : (3 + ($jobIndex % 5));

            for ($n = 0; $n < $applicants && $created < 280; $n++) {
                $student = $students[($jobIndex * 7 + $n) % $students->count()];
                $status = $statuses[($jobIndex + $n) % count($statuses)];

                $this->store($student, $job, $status, 'Available on the listed days.');
                $created++;
            }
        }

        if ($kurmi !== null) {
            foreach ($jobs->slice(2, 5) as $job) {
                $this->store($kurmi, $job, ApplicationStatus::Submitted, 'I can start after class on weekdays.');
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
