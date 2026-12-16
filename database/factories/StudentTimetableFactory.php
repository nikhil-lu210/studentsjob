<?php

namespace Database\Factories;

use App\Models\AcademicTerm;
use App\Models\StudentProfile;
use App\Models\StudentTimetable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentTimetable>
 */
class StudentTimetableFactory extends Factory
{
    protected $model = StudentTimetable::class;

    public function definition(): array
    {
        return [
            'student_profile_id' => StudentProfile::factory(),
            'academic_term_id' => AcademicTerm::factory(),
            'outside_hours_per_week' => 0,
        ];
    }
}
