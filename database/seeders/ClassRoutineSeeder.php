<?php

namespace Database\Seeders;

use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Institution;
use App\Models\InstitutionClassRoutine;
use App\Models\InstitutionRoutineSlot;
use App\Models\Program;
use App\Models\User;
use App\Support\Academic\InstitutionSessionCalendar;
use Illuminate\Database\Seeder;

class ClassRoutineSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed the class routine in production.');

            return;
        }

        $institution = Institution::query()->where('slug', 'nup')->first();
        $session = $institution === null ? null : AcademicSession::query()
            ->where('institution_id', $institution->id)
            ->where('name', 'Winter')
            ->first();

        if ($institution === null || $session === null) {
            return;
        }

        $window = app(InstitutionSessionCalendar::class)->windowFor($session, 2026);
        $path = resource_path('academic/class-routine-demo.csv');
        $catalog = new NupAcademicCatalogSeeder;
        $rows = $catalog->routineRows();

        $routine = InstitutionClassRoutine::query()->updateOrCreate(
            [
                'institution_id' => $institution->id,
                'academic_session_id' => $session->id,
                'session_year' => 2026,
            ],
            [
                'window_starts_on' => $window['starts_on'],
                'window_ends_on' => $window['ends_on'],
                'uploaded_by' => User::query()->where('email', 'career@nup.ac.cy')->value('id'),
                'original_filename' => 'class-routine-demo.csv',
                'checksum' => is_file($path) ? hash_file('sha256', $path) : null,
                'uploaded_at' => now(),
            ],
        );

        InstitutionRoutineSlot::query()->where('institution_class_routine_id', $routine->id)->delete();

        $now = now();
        $slots = [];

        foreach ($rows as $row) {
            $degree = DegreeType::query()
                ->where('institution_id', $institution->id)
                ->where('name', $row['degree'])
                ->first();
            $program = $degree === null ? null : Program::query()
                ->where('degree_type_id', $degree->id)
                ->where('name', $row['program'])
                ->first();

            if ($degree === null || $program === null) {
                continue;
            }

            $slots[] = [
                'institution_class_routine_id' => $routine->id,
                'degree_type_id' => $degree->id,
                'program_id' => $program->id,
                'semester_number' => (int) $row['semester_number'],
                'day' => substr($row['day'], 0, 3),
                'start_time' => $row['start_time'],
                'end_time' => $row['end_time'],
                'subject_code' => $row['subject_code'] ?? null,
                'subject' => $row['subject'] ?? null,
                'location' => $row['location'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($slots, 50) as $chunk) {
            InstitutionRoutineSlot::query()->insert($chunk);
        }

        $this->seedBaselineRoutines();
    }

    /**
     * Colleges and the other universities share a short morning class so their
     * students have a timetable the compliance check can use.
     */
    protected function seedBaselineRoutines(): void
    {
        $calendar = app(InstitutionSessionCalendar::class);
        $now = now();

        Institution::query()
            ->where('is_active', true)
            ->where('slug', '!=', 'nup')
            ->orderBy('id')
            ->each(function (Institution $institution) use ($calendar, $now): void {
                $session = AcademicSession::query()
                    ->where('institution_id', $institution->id)
                    ->where('name', 'Winter')
                    ->first();

                if ($session === null) {
                    return;
                }

                $window = $calendar->windowFor($session, 2026);
                $routine = InstitutionClassRoutine::query()->updateOrCreate(
                    [
                        'institution_id' => $institution->id,
                        'academic_session_id' => $session->id,
                        'session_year' => 2026,
                    ],
                    [
                        'window_starts_on' => $window['starts_on'],
                        'window_ends_on' => $window['ends_on'],
                        'uploaded_by' => User::query()->where('email', 'career@'.$institution->domain)->value('id'),
                        'original_filename' => 'baseline-routine.csv',
                        'checksum' => null,
                        'uploaded_at' => $now,
                    ],
                );

                InstitutionRoutineSlot::query()->where('institution_class_routine_id', $routine->id)->delete();

                $programs = Program::query()->where('institution_id', $institution->id)->get();
                $rows = [];

                foreach ($programs as $program) {
                    for ($semester = 1; $semester <= (int) $program->teaching_semester_count; $semester++) {
                        $rows[] = [
                            'institution_class_routine_id' => $routine->id,
                            'degree_type_id' => $program->degree_type_id,
                            'program_id' => $program->id,
                            'semester_number' => $semester,
                            'day' => 'Mon',
                            'start_time' => '08:00',
                            'end_time' => '09:30',
                            'subject_code' => 'GEN'.$semester,
                            'subject' => 'Core class',
                            'location' => 'Room 1',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }

                if ($rows !== []) {
                    InstitutionRoutineSlot::query()->insert($rows);
                }
            });
    }
}
