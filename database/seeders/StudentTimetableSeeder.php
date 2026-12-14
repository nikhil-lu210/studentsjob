<?php

namespace Database\Seeders;

use App\Actions\Student\SaveStudentTimetable;
use App\Models\StudentProfile;
use App\Support\Academic\FindValidProgramRoutine;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\BusinessClock;
use App\Support\Compliance\ComplianceChecker;
use Illuminate\Database\Seeder;

class StudentTimetableSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed class timetables in production.');

            return;
        }

        $checker = app(ComplianceChecker::class);
        $resolver = app(ResolveStudentSemester::class);
        $routines = app(FindValidProgramRoutine::class);
        $save = app(SaveStudentTimetable::class);
        $today = BusinessClock::todayDateString();
        $saved = 0;

        StudentProfile::query()
            ->with(['program', 'academicSession', 'institution'])
            ->orderBy('id')
            ->each(function (StudentProfile $profile) use ($checker, $resolver, $routines, $save, $today, &$saved): void {
                $resolution = $resolver->forProfile($profile);
                $openWork = (bool) ($resolution['is_last_no_classes'] ?? false)
                    || ($resolution['reason'] ?? null) === 'after_program_end';

                if ($openWork) {
                    return;
                }

                $term = $checker->currentTerm($profile, $today);

                if ($term === null) {
                    return;
                }

                $slots = [];

                if (($resolution['is_teaching'] ?? false) === true) {
                    $published = $routines->slotsForProfile($profile);

                    if ($published->isEmpty()) {
                        return;
                    }

                    $slots = $published->map(fn ($slot): array => [
                        'day' => strtolower(substr((string) $slot->day, 0, 3)),
                        'starts_at' => substr((string) $slot->start_time, 0, 5),
                        'ends_at' => substr((string) $slot->end_time, 0, 5),
                        'label' => $slot->subject ?: $slot->subject_code,
                    ])->values()->all();
                }

                $save->handle($profile, [
                    'academic_term_id' => $term->id,
                    'outside_hours_per_week' => 0,
                ], $slots);

                $saved++;
            });

        $this->command?->info('Saved '.$saved.' class timetables for the current term.');
    }
}
