<?php

namespace Database\Seeders;

use App\Enums\AcademicPeriodKind;
use App\Enums\ComplianceCheckKey;
use App\Enums\EmploymentType;
use App\Enums\StudentStatus;
use App\Models\ComplianceRule;
use App\Models\ComplianceRuleSet;
use App\Models\Sector;
use Illuminate\Database\Seeder;

class ComplianceRuleSeeder extends Seeder
{
    public function run(): void
    {
        $set = ComplianceRuleSet::query()->updateOrCreate(
            ['version' => 'prototype-2026-12'],
            [
                'label' => 'Prototype Cyprus student-work pack',
                'effective_from' => '2026-01-01',
                'effective_to' => null,
                'is_active' => true,
                'notes' => 'Prototype reading of hour caps and sector permissions for research — not legal advice. Every rule is unverified until Super Admin confirms.',
            ]
        );

        $set->rules()->delete();

        foreach (StudentStatus::cases() as $status) {
            ComplianceRule::query()->create([
                'compliance_rule_set_id' => $set->id,
                'check_key' => ComplianceCheckKey::StudentGroup,
                'student_status' => $status,
                'period_kind' => null,
                'sector_id' => null,
                'config' => [
                    'may_work' => true,
                    'blocked_employment_types' => $status === StudentStatus::ThirdCountry
                        ? [EmploymentType::FullTime->value]
                        : [],
                ],
                'is_verified' => false,
                'unverified_label' => 'Student group / employment-type permissions ('.$status->value.')',
            ]);

            ComplianceRule::query()->create([
                'compliance_rule_set_id' => $set->id,
                'check_key' => ComplianceCheckKey::FirstSemester,
                'student_status' => $status,
                'config' => [
                    'block_all_work' => false,
                    'max_hours' => 20,
                ],
                'is_verified' => false,
                'unverified_label' => 'First-semester condition ('.$status->value.')',
            ]);

            ComplianceRule::query()->create([
                'compliance_rule_set_id' => $set->id,
                'check_key' => ComplianceCheckKey::WeeklyHourCap,
                'student_status' => $status,
                'period_kind' => AcademicPeriodKind::Teaching,
                'config' => ['max_hours' => 20],
                'is_verified' => false,
                'unverified_label' => 'Teaching-period weekly cap 20h ('.$status->value.')',
            ]);

            ComplianceRule::query()->create([
                'compliance_rule_set_id' => $set->id,
                'check_key' => ComplianceCheckKey::WeeklyHourCap,
                'student_status' => $status,
                'period_kind' => AcademicPeriodKind::NonTeaching,
                'config' => ['max_hours' => 38],
                'is_verified' => false,
                'unverified_label' => 'Non-teaching weekly cap 38h ('.$status->value.')',
            ]);
        }

        foreach (Sector::query()->orderBy('id')->get() as $sector) {
            foreach (StudentStatus::cases() as $status) {
                ComplianceRule::query()->create([
                    'compliance_rule_set_id' => $set->id,
                    'check_key' => ComplianceCheckKey::SectorPermission,
                    'student_status' => $status,
                    'sector_id' => $sector->id,
                    'config' => ['allowed' => true],
                    'is_verified' => false,
                    'unverified_label' => 'Sector '.$sector->name.' for '.$status->value,
                ]);
            }
        }

        ComplianceRule::query()->create([
            'compliance_rule_set_id' => $set->id,
            'check_key' => ComplianceCheckKey::ClassOverlap,
            'student_status' => null,
            'config' => ['enabled' => true],
            'is_verified' => false,
            'unverified_label' => 'Class timetable overlap check',
        ]);
    }
}
