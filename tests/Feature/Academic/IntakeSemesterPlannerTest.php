<?php

namespace Tests\Feature\Academic;

use App\Enums\IntakeSemesterKind;
use App\Models\Intake;
use App\Models\IntakeSemester;
use App\Support\Academic\IntakeSemesterPlanner;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class IntakeSemesterPlannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejects_overlapping_semester_dates(): void
    {
        $intake = Intake::factory()->create();
        IntakeSemester::factory()->create([
            'intake_id' => $intake->id,
            'label' => 'Sem 1',
            'starts_on' => '2025-10-01',
            'ends_on' => '2026-01-31',
            'sort_order' => 1,
        ]);

        $this->expectException(ValidationException::class);

        app(IntakeSemesterPlanner::class)->assertNoOverlap(
            $intake->semesters()->get(),
            [
                'starts_on' => '2026-01-15',
                'ends_on' => '2026-05-31',
                'label' => 'Sem 2',
            ],
        );
    }

    public function test_resolves_gap_as_break_and_after_last_as_finished(): void
    {
        $intake = Intake::factory()->create();
        IntakeSemester::factory()->create([
            'intake_id' => $intake->id,
            'label' => 'Sem 1',
            'kind' => IntakeSemesterKind::Teaching,
            'starts_on' => '2025-10-01',
            'ends_on' => '2026-01-31',
            'sort_order' => 1,
        ]);
        IntakeSemester::factory()->create([
            'intake_id' => $intake->id,
            'label' => 'Sem 2',
            'kind' => IntakeSemesterKind::Teaching,
            'starts_on' => '2026-02-01',
            'ends_on' => '2026-05-31',
            'sort_order' => 2,
        ]);
        IntakeSemester::factory()->create([
            'intake_id' => $intake->id,
            'label' => 'Sem 3',
            'kind' => IntakeSemesterKind::NoClasses,
            'starts_on' => '2026-10-01',
            'ends_on' => '2027-01-31',
            'sort_order' => 3,
        ]);

        $planner = app(IntakeSemesterPlanner::class);
        $intake->load('semesters');

        $gap = $planner->resolveForDate($intake, Carbon::parse('2026-07-15'));
        $this->assertSame('gap_break', $gap['status']);
        $this->assertSame(IntakeSemesterKind::Break, $gap['kind']);

        $finished = $planner->resolveForDate($intake, Carbon::parse('2027-03-01'));
        $this->assertSame('finished', $finished['status']);

        $active = $planner->resolveForDate($intake, Carbon::parse('2026-11-01'));
        $this->assertSame('semester', $active['status']);
        $this->assertSame('Sem 3', $active['label']);
    }
}
