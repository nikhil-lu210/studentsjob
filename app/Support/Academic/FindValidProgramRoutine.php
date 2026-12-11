<?php

namespace App\Support\Academic;

use App\Models\InstitutionClassRoutine;
use App\Models\InstitutionRoutineSlot;
use App\Models\StudentProfile;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class FindValidProgramRoutine
{
    public function __construct(
        protected ResolveStudentSemester $resolver = new ResolveStudentSemester,
    ) {}

    public function forProfile(StudentProfile $profile, ?CarbonInterface $on = null): ?InstitutionClassRoutine
    {
        $on = Carbon::parse($on ?? now())->startOfDay();
        $resolution = $this->resolver->forProfile($profile, $on);

        if (! $resolution['is_teaching']
            || $resolution['academic_session_id'] === null
            || $resolution['session_year'] === null
            || $resolution['semester_number'] === null
            || $profile->program_id === null) {
            return null;
        }

        $institutionId = $profile->institution_id;
        if (! $institutionId) {
            return null;
        }

        $routine = InstitutionClassRoutine::query()
            ->where('institution_id', $institutionId)
            ->where('academic_session_id', $resolution['academic_session_id'])
            ->where('session_year', $resolution['session_year'])
            ->with([
                'academicSession',
                'slots' => function ($query) use ($profile, $resolution): void {
                    $query->where('program_id', $profile->program_id)
                        ->where('semester_number', $resolution['semester_number']);
                },
            ])
            ->first();

        if (! $routine || ! $routine->isValidOn($on)) {
            return null;
        }

        if ($routine->slots->isEmpty()) {
            return null;
        }

        return $routine;
    }

    /**
     * @return Collection<int, InstitutionRoutineSlot>
     */
    public function slotsForProfile(StudentProfile $profile, ?CarbonInterface $on = null): Collection
    {
        $routine = $this->forProfile($profile, $on);

        return $routine?->slots ?? collect();
    }

    public function teachingRequiresPublishedRoutine(StudentProfile $profile, ?CarbonInterface $on = null): bool
    {
        $resolution = $this->resolver->forProfile($profile, $on);

        return $resolution['is_teaching'] === true;
    }
}
