<?php

namespace Tests\Feature\Auth;

use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class InstitutionSeedingSideEffectsTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_sends_no_mail_and_logs_institutions_without_causer(): void
    {
        Mail::fake();

        $this->seed(DatabaseSeeder::class);

        Mail::assertNothingSent();
        Mail::assertNothingQueued();

        $institutionCount = Institution::query()->count();
        $domainCount = InstitutionEmailDomain::query()->count();

        $this->assertGreaterThan(0, $institutionCount);
        $this->assertGreaterThan(0, $domainCount);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => Institution::class,
            'event' => 'created',
            'causer_id' => null,
        ]);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => InstitutionEmailDomain::class,
            'event' => 'created',
            'causer_id' => null,
        ]);

        $this->assertSame(
            $institutionCount,
            Activity::query()
                ->where('subject_type', Institution::class)
                ->where('event', 'created')
                ->count()
        );
    }
}
