<?php

namespace Tests\Feature\Academic;

use App\Enums\Role;
use App\Models\AcademicSession;
use App\Models\Institution;
use App\Models\InstitutionClassRoutine;
use App\Models\InstitutionRoutineSlot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class AcademicCalendarRoutineViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_calendar_shows_current_session_routine_slots(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-10'));

        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $winter = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
        ]);

        $routine = InstitutionClassRoutine::query()->create([
            'institution_id' => $institution->id,
            'academic_session_id' => $winter->id,
            'session_year' => 2026,
            'window_starts_on' => '2026-10-01',
            'window_ends_on' => '2027-01-31',
            'uploaded_at' => now(),
        ]);

        InstitutionRoutineSlot::query()->create([
            'institution_class_routine_id' => $routine->id,
            'day' => 'Mon',
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'course_code' => 'ISDI501',
            'course_title' => 'Research Methods',
        ]);

        $this->actingAs($officer)
            ->get(route('institute.academic.calendar'))
            ->assertOk()
            ->assertSeeText('Winter 2026')
            ->assertSeeText('Research Methods')
            ->assertSeeText('10:00');

        Carbon::setTestNow();
    }
}
