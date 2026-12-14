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
    public const PER_EMPLOYER = 3;

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed demo vacancies in production.');

            return;
        }

        $sectors = Sector::query()->where('is_active', true)->orderBy('id')->get();
        $employers = Employer::query()->with('user')->where('approval_status', 'approved')->orderBy('id')->get();
        $nup = Institution::query()->where('slug', 'nup')->first();
        $careerId = User::query()->where('email', 'career@nup.ac.cy')->value('id');

        if ($sectors->isEmpty() || $employers->isEmpty() || $nup === null) {
            return;
        }

        JobListing::query()->where('scenario_key', 'like', 'demo-nup-%')->delete();

        foreach ($employers as $employer) {
            JobListing::query()
                ->where('company_name', $employer->company_name)
                ->whereNull('employer_id')
                ->update([
                    'employer_id' => $employer->id,
                    'created_by' => $employer->user_id,
                ]);
        }

        $titles = [
            'Cafe attendant',
            'Front desk assistant',
            'Weekend sales assistant',
            'Kitchen helper',
            'Reception cover',
            'Barista',
        ];
        $locations = ['Paphos harbour', 'Kato Paphos', 'Coral Bay', 'Chloraka', 'Geroskipou', 'Paphos centre'];
        $daySets = [
            ['sat', 'sun'],
            ['mon', 'wed', 'fri'],
            ['thu', 'fri'],
        ];
        $sequence = 0;

        foreach ($employers as $index => $employer) {
            $already = JobListing::query()->where('employer_id', $employer->id)->count();
            $needed = max(0, self::PER_EMPLOYER - $already);

            for ($slot = 1; $slot <= $needed; $slot++) {
                $sequence++;
                $kind = $this->kindFor($index, $slot, $needed);
                $type = $slot === 2 ? EmploymentType::Internship : EmploymentType::PartTime;
                $lifecycle = match ($kind) {
                    'draft' => JobListingLifecycleStatus::Draft,
                    'paused' => JobListingLifecycleStatus::Paused,
                    'closed' => JobListingLifecycleStatus::Closed,
                    default => JobListingLifecycleStatus::Published,
                };
                $published = $lifecycle === JobListingLifecycleStatus::Published;
                $office = $kind === 'institute';

                JobListing::query()->updateOrCreate(
                    ['scenario_key' => sprintf('demo-nup-%03d', $sequence)],
                    [
                        'employer_id' => $employer->id,
                        'created_by' => $office ? $careerId : $employer->user_id,
                        'posted_by_institution_id' => $office ? $nup->id : null,
                        'lifecycle_status' => $lifecycle,
                        'sector_id' => $sectors[($sequence - 1) % $sectors->count()]->id,
                        'title' => $titles[($sequence - 1) % count($titles)].($office ? ' (Career Office)' : ''),
                        'company_name' => $employer->company_name,
                        'location' => $locations[($sequence - 1) % count($locations)],
                        'employment_type' => $type,
                        'sponsorship_offered' => false,
                        'is_unpaid' => false,
                        'is_student_eligible' => true,
                        'is_recommended' => $slot === 1,
                        'is_published' => $published,
                        'published_at' => $published ? now()->subDays($sequence) : null,
                        'summary' => 'Part-time student shift in Paphos. Training is given on the first day.',
                        'description' => 'Help the team during busy hours, follow the shift brief, and keep the workplace tidy. Suitable for a student timetable.',
                        'responsibilities' => ['Follow the shift brief', 'Help customers', 'Keep the station tidy'],
                        'requirements' => ['Reliable attendance', 'Clear spoken English'],
                        'pay_min' => 8.50,
                        'pay_max' => 11.00,
                        'currency' => 'EUR',
                        'pay_period' => PayPeriod::Hourly,
                        'scheduled_hours_per_week' => 8 + ($slot % 3) * 2,
                        'positions_to_fill' => 3,
                        'work_days' => $daySets[($slot - 1) % count($daySets)],
                        'work_starts_at' => '10:00',
                        'work_ends_at' => '18:00',
                        'starts_on' => now()->subWeek()->toDateString(),
                        'ends_on' => $kind === 'closed' ? now()->subDay()->toDateString() : now()->addMonths(3)->toDateString(),
                    ],
                );
            }
        }

        JobListing::query()->updateOrCreate(
            ['scenario_key' => 'demo-nup-office'],
            [
                'employer_id' => null,
                'created_by' => $careerId,
                'posted_by_institution_id' => $nup->id,
                'lifecycle_status' => JobListingLifecycleStatus::Published,
                'sector_id' => $sectors->first()->id,
                'title' => 'Front desk assistant (Career Office)',
                'company_name' => 'Walk-in Catering Co',
                'location' => 'Geroskipou',
                'employment_type' => EmploymentType::PartTime,
                'sponsorship_offered' => false,
                'is_unpaid' => false,
                'is_student_eligible' => true,
                'is_recommended' => false,
                'is_published' => true,
                'published_at' => now()->subDay(),
                'summary' => 'Career Office cover shift for a walk-in employer.',
                'description' => 'Help the team during busy hours, follow the shift brief, and keep the workplace tidy.',
                'responsibilities' => ['Follow the shift brief', 'Help customers'],
                'requirements' => ['Reliable attendance'],
                'pay_min' => 8.50,
                'pay_max' => 10.00,
                'currency' => 'EUR',
                'pay_period' => PayPeriod::Hourly,
                'scheduled_hours_per_week' => 8,
                'positions_to_fill' => 3,
                'work_days' => ['sat', 'sun'],
                'work_starts_at' => '10:00',
                'work_ends_at' => '18:00',
                'starts_on' => now()->subWeek()->toDateString(),
                'ends_on' => now()->addMonths(3)->toDateString(),
            ],
        );
    }

    protected function kindFor(int $employerIndex, int $slot, int $needed): string
    {
        if ($slot < $needed) {
            return 'employer';
        }

        return match ($employerIndex % 4) {
            0 => 'draft',
            1 => 'paused',
            2 => 'closed',
            default => 'institute',
        };
    }
}
