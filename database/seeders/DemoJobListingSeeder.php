<?php

namespace Database\Seeders;

use App\Enums\EmploymentType;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\PayPeriod;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoJobListingSeeder extends Seeder
{
    public const COUNT = 160;

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed demo vacancies in production.');

            return;
        }

        $sectors = Sector::query()->where('is_active', true)->get();
        $employers = Employer::query()->with('user')->where('approval_status', 'approved')->get();
        $nup = Institution::query()->where('slug', 'nup')->first();
        $careerId = User::query()->where('email', 'career@nup.ac.cy')->value('id');

        if ($sectors->isEmpty() || $employers->isEmpty() || $nup === null) {
            return;
        }

        $titles = [
            'Cafe attendant',
            'Front desk assistant',
            'Weekend sales assistant',
            'Kitchen helper',
            'Stock associate',
            'Reception cover',
            'Tour guide assistant',
            'Social media helper',
            'Barista',
            'Housekeeping assistant',
            'Retail merchandiser',
            'Beach club host',
            'Pharmacy counter assistant',
            'Delivery coordinator',
            'Guest relations intern',
        ];

        $locations = ['Paphos harbour', 'Kato Paphos', 'Coral Bay', 'Chloraka', 'Geroskipou', 'Paphos centre'];
        $daySets = [
            ['mon', 'tue', 'wed'],
            ['thu', 'fri'],
            ['sat', 'sun'],
            ['mon', 'wed', 'fri'],
            ['tue', 'thu', 'sat'],
        ];

        for ($i = 1; $i <= self::COUNT; $i++) {
            $kind = match (true) {
                $i <= 20 => 'institute',
                $i > 150 => 'draft',
                $i > 145 => 'paused',
                $i > 140 => 'closed',
                default => 'employer',
            };

            $employer = $employers[($i - 1) % $employers->count()];
            $unregistered = $kind === 'institute' && $i % 2 === 0;
            $paid = $i % 17 !== 0;
            $type = match ($i % 5) {
                0 => EmploymentType::Internship,
                1 => EmploymentType::FullTime,
                default => EmploymentType::PartTime,
            };

            $lifecycle = match ($kind) {
                'draft' => JobListingLifecycleStatus::Draft,
                'paused' => JobListingLifecycleStatus::Paused,
                'closed' => JobListingLifecycleStatus::Closed,
                default => JobListingLifecycleStatus::Published,
            };

            $published = $lifecycle === JobListingLifecycleStatus::Published;

            JobListing::query()->updateOrCreate(
                ['scenario_key' => sprintf('demo-nup-%03d', $i)],
                [
                    'employer_id' => $unregistered ? null : $employer->id,
                    'created_by' => $kind === 'institute' ? $careerId : $employer->user_id,
                    'posted_by_institution_id' => $kind === 'institute' ? $nup->id : null,
                    'lifecycle_status' => $lifecycle,
                    'sector_id' => $sectors[($i - 1) % $sectors->count()]->id,
                    'title' => $titles[$i % count($titles)].($kind === 'institute' ? ' (Career Office)' : ''),
                    'company_name' => $unregistered ? 'Walk-in Catering Co' : $employer->company_name,
                    'location' => $locations[$i % count($locations)],
                    'employment_type' => $type,
                    'sponsorship_offered' => $i % 13 === 0,
                    'is_unpaid' => ! $paid,
                    'is_student_eligible' => $i % 19 !== 0,
                    'is_recommended' => $i % 8 === 0,
                    'is_published' => $published,
                    'published_at' => $published ? now()->subDays($i % 21) : null,
                    'summary' => 'Part-time student shift in Paphos. Training is given on the first day.',
                    'description' => 'Help the team during busy hours, follow the shift brief, and keep the workplace tidy. Suitable for a student timetable.',
                    'responsibilities' => ['Follow the shift brief', 'Help customers', 'Keep the station tidy'],
                    'requirements' => ['Reliable attendance', 'Clear spoken English'],
                    'pay_min' => $paid ? ($type === EmploymentType::FullTime ? 1100 : 8.50) : null,
                    'pay_max' => $paid ? ($type === EmploymentType::FullTime ? 1400 : 11.00) : null,
                    'currency' => 'EUR',
                    'pay_period' => $paid ? ($type === EmploymentType::FullTime ? PayPeriod::Monthly : PayPeriod::Hourly) : null,
                    'scheduled_hours_per_week' => $type === EmploymentType::FullTime ? 20 : (8 + ($i % 8)),
                    'positions_to_fill' => 3 + ($i % 3),
                    'work_days' => $daySets[$i % count($daySets)],
                    'work_starts_at' => '10:00',
                    'work_ends_at' => '18:00',
                    'starts_on' => now()->subWeek()->toDateString(),
                    'ends_on' => $kind === 'closed' ? now()->subDay()->toDateString() : now()->addMonths(3)->toDateString(),
                ],
            );
        }
    }
}
