<?php

namespace Tests\Feature\Student;

use App\Enums\Role;
use App\Livewire\Student\Schedule;
use App\Models\AcademicTerm;
use App\Models\Institution;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class ScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
    }

    public function test_student_can_open_the_class_timetable_page(): void
    {
        [$user] = $this->studentWithTerm();

        $this->actingAs($user)
            ->get(route('student.schedule'))
            ->assertOk()
            ->assertSee('Class timetable')
            ->assertSee('Class blocks')
            ->assertSee('js-form-nice-select', false)
            ->assertSee('js-form-timepicker', false)
            ->assertSee("Livewire.hook('morph.added'", false)
            ->assertDontSee('type="time"', false);
    }

    public function test_student_can_save_a_class_block_from_the_timetable_page(): void
    {
        [$user, $term] = $this->studentWithTerm();

        Livewire::actingAs($user)
            ->test(Schedule::class)
            ->set('academic_term_id', $term->id)
            ->set('classSlots', [
                ['day' => 'tue', 'starts_at' => '10:00', 'ends_at' => '12:00', 'label' => 'Seminar'],
            ])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('student_class_slots', [
            'day' => 'tue',
            'starts_at' => '10:00',
            'ends_at' => '12:00',
            'label' => 'Seminar',
        ]);

        $this->actingAs($user)
            ->get(route('student.schedule'))
            ->assertOk()
            ->assertSee('Seminar');
    }

    /**
     * @return array{0: User, 1: AcademicTerm}
     */
    protected function studentWithTerm(): array
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        $user = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->documentsApproved()->for($user)->create([
            'institution_id' => $institution->id,
        ]);

        $term = AcademicTerm::factory()->create([
            'institution_id' => $institution->id,
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-08-31',
            'is_active' => true,
        ]);

        return [$user->fresh(['studentProfile']), $term];
    }
}
