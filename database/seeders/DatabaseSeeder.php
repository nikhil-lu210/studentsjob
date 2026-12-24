<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Model events stay on so JobListing pay rules (and similar) run during seed.
     */
    public function run(): void
    {
        $this->call(InstitutionSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(SectorSeeder::class);
        $this->call(SkillSeeder::class);
        $this->call(AcademicCalendarSeeder::class);
        $this->call(ComplianceRuleSeeder::class);
        $this->call(NupAcademicCatalogSeeder::class);
        $this->call(EmployerSeeder::class);
        $this->call(StudentSeeder::class);
        $this->call(JobListingSeeder::class);
        $this->call(DemoJobListingSeeder::class);
        $this->call(ClassRoutineSeeder::class);
        $this->call(StudentTimetableSeeder::class);
        $this->call(JobApplicationSeeder::class);
        $this->call(Rq3EvaluationSeeder::class);
    }
}
