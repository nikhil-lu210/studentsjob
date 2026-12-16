<?php

namespace App\Support\Student;

use App\Models\AcademicSession;
use App\Models\InstitutionClassRoutine;
use App\Models\StudentProfile;
use App\Support\Academic\FindValidProgramRoutine;
use App\Support\Academic\ResolveStudentSemester;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class StudentAcademicSnapshot
{
    public function __construct(
        protected ResolveStudentSemester $semesterResolver,
        protected FindValidProgramRoutine $routineFinder,
    ) {}

    /**
     * @return array{
     *     resolution: array<string, mixed>,
     *     routine: InstitutionClassRoutine|null,
     *     slotsByDay: Collection<string, Collection<int, mixed>>,
     *     routineCounts: Collection<string, int>,
     *     routineDays: list<string>,
     *     routineSession: AcademicSession|null,
     *     totalRoutineSlots: int
     * }
     */
    public function forProfile(StudentProfile $profile, CarbonInterface $today): array
    {
        $resolution = $this->semesterResolver->forProfile($profile, $today);
        $routine = $this->routineFinder->forProfile($profile, $today);
        $slots = $routine?->slots ?? collect();

        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $slotsByDay = collect($days)->mapWithKeys(fn (string $day) => [$day => collect()]);

        foreach ($slots as $slot) {
            if (! $slotsByDay->has($slot->day)) {
                continue;
            }

            $slotsByDay[$slot->day] = $slotsByDay[$slot->day]->push($slot);
        }

        $slotsByDay = $slotsByDay->map(
            fn ($daySlots) => $daySlots->sortBy(fn ($slot) => (string) $slot->start_time)->values()
        );

        $routineSession = $routine?->academicSession;

        if ($routineSession === null && ! empty($resolution['academic_session_id'])) {
            $routineSession = AcademicSession::query()->find($resolution['academic_session_id']);
        }

        return [
            'resolution' => $resolution,
            'routine' => $routine,
            'slotsByDay' => $slotsByDay,
            'routineCounts' => $slotsByDay->map->count(),
            'routineDays' => $days,
            'routineSession' => $routineSession,
            'totalRoutineSlots' => $slots->count(),
        ];
    }
}
