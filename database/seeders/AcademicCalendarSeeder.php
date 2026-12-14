<?php

namespace Database\Seeders;

use App\Enums\AcademicPeriodKind;
use App\Models\AcademicPeriod;
use App\Models\AcademicTerm;
use App\Models\Institution;
use Illuminate\Database\Seeder;

class AcademicCalendarSeeder extends Seeder
{
    public function run(): void
    {
        Institution::query()->where('is_active', true)->orderBy('id')->each(function (Institution $institution): void {
            $this->seedYear($institution);
        });
    }

    protected function seedYear(Institution $institution): void
    {
        $term = AcademicTerm::query()->updateOrCreate(
            [
                'institution_id' => $institution->id,
                'name' => 'Academic year 2026/27',
            ],
            [
                'starts_on' => '2026-09-01',
                'ends_on' => '2027-08-31',
                'is_active' => true,
            ]
        );

        $periods = [
            [
                'label' => 'Autumn teaching',
                'kind' => AcademicPeriodKind::Teaching,
                'starts_on' => '2026-09-01',
                'ends_on' => '2026-12-20',
            ],
            [
                'label' => 'Winter break',
                'kind' => AcademicPeriodKind::NonTeaching,
                'starts_on' => '2026-12-21',
                'ends_on' => '2027-01-10',
            ],
            [
                'label' => 'Spring teaching',
                'kind' => AcademicPeriodKind::Teaching,
                'starts_on' => '2027-01-11',
                'ends_on' => '2027-05-31',
            ],
            [
                'label' => 'Summer recess',
                'kind' => AcademicPeriodKind::NonTeaching,
                'starts_on' => '2027-06-01',
                'ends_on' => '2027-08-31',
            ],
        ];

        foreach ($periods as $period) {
            AcademicPeriod::query()->updateOrCreate(
                [
                    'academic_term_id' => $term->id,
                    'label' => $period['label'],
                ],
                [
                    'kind' => $period['kind'],
                    'starts_on' => $period['starts_on'],
                    'ends_on' => $period['ends_on'],
                ]
            );
        }
    }
}
