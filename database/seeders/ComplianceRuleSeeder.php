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
use RuntimeException;

class ComplianceRuleSeeder extends Seeder
{
    public const VERSION = 'prototype-2026-12';

    public function run(): void
    {
        $existing = ComplianceRuleSet::query()->where('version', self::VERSION)->first();

        if ($existing !== null) {
            $this->ensureSectorPermissionRules($existing);

            if ($this->command) {
                $this->command->info('Compliance rule set '.self::VERSION.' already exists — missing sector rules were filled in.');
            }

            return;
        }

        if (app()->environment('production') && ComplianceRuleSet::query()->exists()) {
            throw new RuntimeException(
                'Refusing to seed a new compliance rule set in production when other sets already exist. Create rules via Super Admin.'
            );
        }

        $set = ComplianceRuleSet::query()->create([
            'version' => self::VERSION,
            'label' => 'Prototype Cyprus student-work pack',
            'effective_from' => '2026-01-01',
            'effective_to' => null,
            'is_active' => true,
            'notes' => 'Prototype reading of hour caps and sector permissions for research — not legal advice. Every rule is unverified until Super Admin confirms.',
        ]);

        foreach (StudentStatus::cases() as $status) {
            $isThirdCountry = $status === StudentStatus::ThirdCountry;

            ComplianceRule::query()->create([
                'compliance_rule_set_id' => $set->id,
                'check_key' => ComplianceCheckKey::StudentGroup,
                'student_status' => $status,
                'period_kind' => null,
                'sector_id' => null,
                'config' => [
                    'may_work' => true,
                    'blocked_employment_types' => $isThirdCountry
                        ? [EmploymentType::FullTime->value]
                        : [],
                ],
                'is_verified' => false,
                'unverified_label' => $isThirdCountry
                    ? 'Student group / employment-type permissions (third_country)'
                    : 'Prototype safeguard — student group ('.$status->value.')',
            ]);

            if ($isThirdCountry) {
                ComplianceRule::query()->create([
                    'compliance_rule_set_id' => $set->id,
                    'check_key' => ComplianceCheckKey::FirstSemester,
                    'student_status' => $status,
                    'config' => [
                        'block_all_work' => false,
                        'max_hours' => 20,
                    ],
                    'is_verified' => false,
                    'unverified_label' => 'First-semester condition (third_country)',
                ]);

                ComplianceRule::query()->create([
                    'compliance_rule_set_id' => $set->id,
                    'check_key' => ComplianceCheckKey::WeeklyHourCap,
                    'student_status' => $status,
                    'period_kind' => AcademicPeriodKind::Teaching,
                    'config' => ['max_hours' => 20],
                    'is_verified' => false,
                    'unverified_label' => 'Teaching-period weekly cap 20h (third_country)',
                ]);

                ComplianceRule::query()->create([
                    'compliance_rule_set_id' => $set->id,
                    'check_key' => ComplianceCheckKey::WeeklyHourCap,
                    'student_status' => $status,
                    'period_kind' => AcademicPeriodKind::NonTeaching,
                    'config' => ['max_hours' => 38],
                    'is_verified' => false,
                    'unverified_label' => 'Non-teaching weekly cap 38h (third_country)',
                ]);
            } else {
                // Prototype safeguards so fail-closed checks have a cap for other statuses.
                ComplianceRule::query()->create([
                    'compliance_rule_set_id' => $set->id,
                    'check_key' => ComplianceCheckKey::FirstSemester,
                    'student_status' => $status,
                    'config' => [
                        'block_all_work' => false,
                        'max_hours' => 20,
                    ],
                    'is_verified' => false,
                    'unverified_label' => 'Prototype safeguard — first semester 20h ('.$status->value.')',
                ]);

                ComplianceRule::query()->create([
                    'compliance_rule_set_id' => $set->id,
                    'check_key' => ComplianceCheckKey::WeeklyHourCap,
                    'student_status' => $status,
                    'period_kind' => AcademicPeriodKind::Teaching,
                    'config' => ['max_hours' => 20],
                    'is_verified' => false,
                    'unverified_label' => 'Prototype safeguard — teaching cap 20h ('.$status->value.')',
                ]);

                ComplianceRule::query()->create([
                    'compliance_rule_set_id' => $set->id,
                    'check_key' => ComplianceCheckKey::WeeklyHourCap,
                    'student_status' => $status,
                    'period_kind' => AcademicPeriodKind::NonTeaching,
                    'config' => ['max_hours' => 38],
                    'is_verified' => false,
                    'unverified_label' => 'Prototype safeguard — non-teaching cap 38h ('.$status->value.')',
                ]);
            }

            $this->ensureSectorPermissionRules($set, $status);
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

    protected function ensureSectorPermissionRules(ComplianceRuleSet $set, ?StudentStatus $onlyStatus = null): void
    {
        $statuses = $onlyStatus === null ? StudentStatus::cases() : [$onlyStatus];

        foreach ($statuses as $status) {
            $isThirdCountry = $status === StudentStatus::ThirdCountry;

            foreach (Sector::query()->orderBy('id')->get() as $sector) {
                $exists = ComplianceRule::query()
                    ->where('compliance_rule_set_id', $set->id)
                    ->where('check_key', ComplianceCheckKey::SectorPermission)
                    ->where('student_status', $status)
                    ->where('sector_id', $sector->id)
                    ->exists();

                if ($exists) {
                    continue;
                }

                ComplianceRule::query()->create([
                    'compliance_rule_set_id' => $set->id,
                    'check_key' => ComplianceCheckKey::SectorPermission,
                    'student_status' => $status,
                    'sector_id' => $sector->id,
                    'config' => ['allowed' => true],
                    'is_verified' => false,
                    'unverified_label' => $isThirdCountry
                        ? 'Sector '.$sector->name.' for third_country'
                        : 'Prototype safeguard — sector '.$sector->name.' for '.$status->value,
                ]);
            }
        }
    }
}
