<?php

namespace Tests\Feature\Student;

use App\Enums\EmploymentType;
use App\Enums\PayPeriod;
use App\Models\JobListing;
use App\Models\Sector;
use App\Support\BusinessClock;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class JobListingPublishedScopeTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_published_scope_matches_every_flag_and_date_combination(): void
    {
        Carbon::setTestNow('2026-12-09 12:00:00');

        $sector = Sector::factory()->create();

        $cases = [
            'true_past' => ['is_published' => true, 'published_at' => now()->subHour(), 'expect' => true],
            'true_now' => ['is_published' => true, 'published_at' => now(), 'expect' => true],
            'true_future' => ['is_published' => true, 'published_at' => now()->addHour(), 'expect' => false],
            'true_null' => ['is_published' => true, 'published_at' => null, 'expect' => false],
            'false_past' => ['is_published' => false, 'published_at' => now()->subHour(), 'expect' => false],
            'false_future' => ['is_published' => false, 'published_at' => now()->addHour(), 'expect' => false],
            'false_null' => ['is_published' => false, 'published_at' => null, 'expect' => false],
        ];

        foreach ($cases as $key => $case) {
            JobListing::factory()->create([
                'sector_id' => $sector->id,
                'scenario_key' => 'published-scope-'.$key,
                'is_published' => $case['is_published'],
                'published_at' => $case['published_at'],
            ]);
        }

        $publishedKeys = JobListing::query()
            ->published()
            ->pluck('scenario_key')
            ->all();

        foreach ($cases as $key => $case) {
            $scenario = 'published-scope-'.$key;
            if ($case['expect']) {
                $this->assertContains($scenario, $publishedKeys, $key.' should be published');
            } else {
                $this->assertNotContains($scenario, $publishedKeys, $key.' should not be published');
            }
        }
    }

    public function test_open_to_students_stays_open_through_last_day_in_business_timezone(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-09 23:45:00', BusinessClock::timezone()));

        $sector = Sector::factory()->create();

        $lastDay = JobListing::factory()->published()->create([
            'sector_id' => $sector->id,
            'scenario_key' => 'ends-today',
            'ends_on' => '2026-12-09',
        ]);
        $endedYesterday = JobListing::factory()->published()->create([
            'sector_id' => $sector->id,
            'scenario_key' => 'ended-yesterday',
            'ends_on' => '2026-12-08',
        ]);

        $openKeys = JobListing::query()->openToStudents()->pluck('scenario_key')->all();

        $this->assertContains('ends-today', $openKeys);
        $this->assertNotContains('ended-yesterday', $openKeys);
        $this->assertTrue($lastDay->fresh()->isOpenToStudents());
        $this->assertFalse($endedYesterday->fresh()->isOpenToStudents());
    }

    public function test_open_to_students_last_day_follows_cyprus_not_utc_when_dates_differ(): void
    {
        $this->assertSame('UTC', config('app.timezone'));
        $this->assertSame('Asia/Nicosia', config('app.business_timezone'));

        // 22:30 UTC is still 9 Dec in UTC, but already 10 Dec 00:30 in Cyprus (EET, UTC+2).
        Carbon::setTestNow(Carbon::parse('2026-12-09 22:30:00', 'UTC'));

        $this->assertSame('2026-12-09', now()->timezone('UTC')->toDateString());
        $this->assertSame('2026-12-10', BusinessClock::todayDateString());

        $sector = Sector::factory()->create();

        $endedOnUtcCalendar = JobListing::factory()->published()->create([
            'sector_id' => $sector->id,
            'scenario_key' => 'ends-09-utc-still',
            'ends_on' => '2026-12-09',
        ]);
        $openOnCyprusDay = JobListing::factory()->published()->create([
            'sector_id' => $sector->id,
            'scenario_key' => 'ends-10-cyprus',
            'ends_on' => '2026-12-10',
        ]);

        $openKeys = JobListing::query()->openToStudents()->pluck('scenario_key')->all();

        $this->assertNotContains('ends-09-utc-still', $openKeys);
        $this->assertContains('ends-10-cyprus', $openKeys);
        $this->assertFalse($endedOnUtcCalendar->fresh()->isOpenToStudents());
        $this->assertTrue($openOnCyprusDay->fresh()->isOpenToStudents());
    }

    public function test_open_to_students_does_not_hide_future_start_date(): void
    {
        Carbon::setTestNow('2026-12-09 12:00:00');

        $listing = JobListing::factory()->published()->create([
            'scenario_key' => 'starts-next-month',
            'starts_on' => '2027-01-15',
            'ends_on' => null,
        ]);

        $this->assertTrue(
            JobListing::query()->openToStudents()->whereKey($listing->id)->exists()
        );
        $this->assertTrue($listing->fresh()->isOpenToStudents());
    }

    public function test_is_open_to_students_matches_scope_in_timezone_west_of_utc(): void
    {
        config(['app.business_timezone' => 'America/New_York']);
        Carbon::setTestNow(Carbon::parse('2026-12-10 02:30:00', 'UTC'));

        // Still 9 Dec evening in New York while UTC is already 10 Dec.
        $this->assertSame('2026-12-09', BusinessClock::todayDateString());
        $this->assertSame('2026-12-10', now()->timezone('UTC')->toDateString());

        $sector = Sector::factory()->create();
        $open = JobListing::factory()->published()->create([
            'sector_id' => $sector->id,
            'scenario_key' => 'ends-09-ny',
            'ends_on' => '2026-12-09',
        ]);
        $closed = JobListing::factory()->published()->create([
            'sector_id' => $sector->id,
            'scenario_key' => 'ended-08-ny',
            'ends_on' => '2026-12-08',
        ]);

        $openKeys = JobListing::query()->openToStudents()->pluck('scenario_key')->all();

        $this->assertContains('ends-09-ny', $openKeys);
        $this->assertNotContains('ended-08-ny', $openKeys);
        $this->assertTrue($open->fresh()->isOpenToStudents());
        $this->assertFalse($closed->fresh()->isOpenToStudents());
    }

    public function test_paid_job_rejects_zero_or_negative_pay(): void
    {
        $sector = Sector::factory()->create();

        $this->expectException(ValidationException::class);

        JobListing::factory()->create([
            'sector_id' => $sector->id,
            'is_unpaid' => false,
            'pay_min' => 0,
            'pay_max' => 10,
            'pay_period' => PayPeriod::Hourly,
        ]);
    }

    public function test_paid_job_requires_minimum_and_rejects_max_below_min(): void
    {
        $sector = Sector::factory()->create();

        $this->expectException(ValidationException::class);

        JobListing::factory()->create([
            'sector_id' => $sector->id,
            'is_unpaid' => false,
            'pay_min' => null,
            'pay_max' => 10,
            'pay_period' => PayPeriod::Hourly,
        ]);
    }

    public function test_paid_job_rejects_maximum_below_minimum(): void
    {
        $sector = Sector::factory()->create();

        $this->expectException(ValidationException::class);

        JobListing::factory()->create([
            'sector_id' => $sector->id,
            'is_unpaid' => false,
            'pay_min' => 12,
            'pay_max' => 10,
            'pay_period' => PayPeriod::Hourly,
        ]);
    }

    public function test_part_time_cannot_be_unpaid(): void
    {
        $sector = Sector::factory()->create();

        $this->expectException(ValidationException::class);

        JobListing::factory()->create([
            'sector_id' => $sector->id,
            'employment_type' => EmploymentType::PartTime,
            'is_unpaid' => true,
            'pay_min' => null,
            'pay_max' => null,
            'pay_period' => null,
        ]);
    }

    public function test_unpaid_job_must_not_have_pay_figures(): void
    {
        $sector = Sector::factory()->create();

        $this->expectException(ValidationException::class);

        JobListing::factory()->create([
            'sector_id' => $sector->id,
            'employment_type' => EmploymentType::Internship,
            'is_unpaid' => true,
            'pay_min' => 5,
            'pay_max' => null,
            'pay_period' => PayPeriod::Hourly,
        ]);
    }

    public function test_pay_label_builds_from_numeric_fields_and_period(): void
    {
        $listing = JobListing::factory()->make([
            'is_unpaid' => false,
            'pay_min' => 8,
            'pay_max' => 10,
            'currency' => 'EUR',
            'pay_period' => PayPeriod::Hourly,
        ]);

        $this->assertSame('€8–10/hour', $listing->payLabel());
    }

    public function test_unpaid_internship_pay_label(): void
    {
        $listing = JobListing::factory()->unpaidInternship()->make();

        $this->assertSame('Unpaid internship', $listing->payLabel());
    }
}
