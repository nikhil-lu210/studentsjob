<?php

namespace Database\Seeders;

use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Institution;
use App\Models\Program;
use Illuminate\Database\Seeder;

class NupAcademicCatalogSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed the NUP academic catalogue in production.');

            return;
        }

        $institution = Institution::query()->where('slug', 'nup')->first();

        Institution::query()
            ->where('slug', '!=', 'nup')
            ->each(fn (Institution $other) => $this->seedBaselineCatalog($other));

        if ($institution === null) {
            return;
        }

        $sessions = [
            ['name' => 'Winter', 'start_month' => 10, 'end_month' => 1, 'break_start_month' => 6, 'break_end_month' => 9, 'is_teaching' => true, 'sort_order' => 0],
            ['name' => 'Spring', 'start_month' => 2, 'end_month' => 5, 'break_start_month' => 6, 'break_end_month' => 9, 'is_teaching' => true, 'sort_order' => 1],
            ['name' => 'Summer', 'start_month' => 6, 'end_month' => 9, 'break_start_month' => null, 'break_end_month' => null, 'is_teaching' => false, 'sort_order' => 2],
        ];

        foreach ($sessions as $session) {
            AcademicSession::query()->updateOrCreate(
                ['institution_id' => $institution->id, 'name' => $session['name']],
                $session,
            );
        }

        $pairs = $this->degreeProgramPairs();
        $semesterCounts = [];

        foreach ($this->routineRows() as $row) {
            $key = $row['degree'].'|'.$row['program'];
            $semesterCounts[$key] = max($semesterCounts[$key] ?? 1, (int) $row['semester_number']);
        }

        foreach ($pairs as $pair) {
            $degree = DegreeType::query()->updateOrCreate(
                ['institution_id' => $institution->id, 'name' => $pair['degree']],
                ['sort_order' => 0],
            );

            $key = $pair['degree'].'|'.$pair['program'];

            Program::query()->updateOrCreate(
                ['degree_type_id' => $degree->id, 'name' => $pair['program']],
                [
                    'institution_id' => $institution->id,
                    'department_label' => $pair['degree'],
                    'teaching_semester_count' => max(6, $semesterCounts[$key] ?? 6),
                    'is_active' => true,
                ],
            );
        }

        // BSc Accounting & Finance is a 3-semester programme. Semester 3 is thesis: no classes.
        $bsc = DegreeType::query()
            ->where('institution_id', $institution->id)
            ->where('name', 'BSc')
            ->first();

        if ($bsc !== null) {
            Program::query()
                ->where('institution_id', $institution->id)
                ->where('degree_type_id', $bsc->id)
                ->where('name', 'Accounting & Finance')
                ->update(['teaching_semester_count' => 3]);
        }
    }

    public function seedBaselineCatalog(Institution $institution): void
    {
        $sessions = [
            ['name' => 'Winter', 'start_month' => 10, 'end_month' => 1, 'break_start_month' => 6, 'break_end_month' => 9, 'is_teaching' => true, 'sort_order' => 0],
            ['name' => 'Spring', 'start_month' => 2, 'end_month' => 5, 'break_start_month' => 6, 'break_end_month' => 9, 'is_teaching' => true, 'sort_order' => 1],
            ['name' => 'Summer', 'start_month' => 6, 'end_month' => 9, 'break_start_month' => null, 'break_end_month' => null, 'is_teaching' => false, 'sort_order' => 2],
        ];

        foreach ($sessions as $session) {
            AcademicSession::query()->updateOrCreate(
                ['institution_id' => $institution->id, 'name' => $session['name']],
                $session,
            );
        }

        foreach ([['BSc', 'Computer Science'], ['BBA', 'Business Administration']] as [$degreeName, $programName]) {
            $degree = DegreeType::query()->updateOrCreate(
                ['institution_id' => $institution->id, 'name' => $degreeName],
                ['sort_order' => 0],
            );

            Program::query()->updateOrCreate(
                ['degree_type_id' => $degree->id, 'name' => $programName],
                [
                    'institution_id' => $institution->id,
                    'department_label' => $degreeName,
                    'teaching_semester_count' => 8,
                    'is_active' => true,
                ],
            );
        }
    }

    /**
     * @return list<array{degree: string, program: string}>
     */
    public function degreeProgramPairs(): array
    {
        $pairs = [];

        foreach ($this->routineRows() as $row) {
            $pairs[$row['degree'].'|'.$row['program']] = [
                'degree' => $row['degree'],
                'program' => $row['program'],
            ];
        }

        if ($pairs === []) {
            return [
                ['degree' => 'BSc', 'program' => 'Computer Science'],
                ['degree' => 'BBA', 'program' => 'Business Administration'],
            ];
        }

        return array_values($pairs);
    }

    /**
     * @return list<array<string, string>>
     */
    public function routineRows(): array
    {
        $path = resource_path('academic/class-routine-demo.csv');

        if (! is_file($path)) {
            return [];
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            return [];
        }

        $header = fgetcsv($handle);
        $rows = [];

        if (is_array($header)) {
            while (($line = fgetcsv($handle)) !== false) {
                if (count($line) < count($header)) {
                    continue;
                }

                $rows[] = array_combine($header, array_slice($line, 0, count($header)));
            }
        }

        fclose($handle);

        return $rows;
    }
}
