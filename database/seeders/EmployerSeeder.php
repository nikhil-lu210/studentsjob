<?php

namespace Database\Seeders;

use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmployerSeeder extends Seeder
{
    public const PASSWORD = '12345678';

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed employers in production.');

            return;
        }

        $nup = Institution::query()->where('slug', 'nup')->first()
            ?? Institution::query()->where('slug', 'neapolis-university-pafos')->first();
        $reviewerId = User::query()->where('email', 'career@nup.ac.cy')->value('id');

        foreach ($this->companies() as $index => $company) {
            $status = $company['status'];

            $user = User::query()->updateOrCreate(
                ['email' => $company['email']],
                [
                    'name' => $company['contact'],
                    'password' => self::PASSWORD,
                    'email_verified_at' => now(),
                    'institution_id' => null,
                ],
            );
            $user->syncRoles([Role::Employer->value]);

            $employer = Employer::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'company_name' => $company['name'],
                    'registration_id' => sprintf('CY-%05d', 24000 + $index),
                    'phone' => $company['phone'],
                    'approval_status' => $status,
                    'rejection_reason' => $status === EmployerApprovalStatus::Rejected
                        ? 'Company documents were incomplete.'
                        : null,
                    'reviewed_at' => $status === EmployerApprovalStatus::Pending ? null : now()->subDays(3),
                    'reviewed_by' => $status === EmployerApprovalStatus::Pending ? null : $reviewerId,
                ],
            );

            if ($nup === null || $status !== EmployerApprovalStatus::Approved) {
                continue;
            }

            EmployerInstitution::query()->updateOrCreate(
                [
                    'employer_id' => $employer->id,
                    'institution_id' => $nup->id,
                ],
                [
                    'status' => EmployerInstitutionStatus::Accepted,
                    'rejection_reason' => null,
                    'responded_at' => now()->subDays(2),
                    'responded_by' => $reviewerId,
                ],
            );
        }

        $demo = User::query()->where('email', 'employer@studentsjob.work')->first();

        if ($demo !== null && $demo->employer === null) {
            $employer = Employer::query()->create([
                'user_id' => $demo->id,
                'company_name' => 'Northwind Analytics Ltd',
                'registration_id' => 'CY-NORTHWIND',
                'phone' => '+357 26 000001',
                'approval_status' => EmployerApprovalStatus::Approved,
                'reviewed_at' => now()->subDays(3),
                'reviewed_by' => $reviewerId,
            ]);

            if ($nup !== null) {
                EmployerInstitution::query()->updateOrCreate(
                    [
                        'employer_id' => $employer->id,
                        'institution_id' => $nup->id,
                    ],
                    [
                        'status' => EmployerInstitutionStatus::Accepted,
                        'rejection_reason' => null,
                        'responded_at' => now()->subDays(2),
                        'responded_by' => $reviewerId,
                    ],
                );
            }
        }
    }

    /**
     * @return list<array{name: string, email: string, contact: string, phone: string, status: EmployerApprovalStatus}>
     */
    public function companies(): array
    {
        $rows = [
            ['Blue Jetty Cafe', EmployerApprovalStatus::Approved],
            ['Coral Bay Inn', EmployerApprovalStatus::Approved],
            ['Harbour Mart', EmployerApprovalStatus::Approved],
            ['Aphrodite Beach Resort', EmployerApprovalStatus::Approved],
            ['Paphos Language Studio', EmployerApprovalStatus::Approved],
            ['Cyprus Tech Labs', EmployerApprovalStatus::Approved],
            ['Student Print Shop', EmployerApprovalStatus::Pending],
            ['White River Waterpark', EmployerApprovalStatus::Rejected],
        ];

        return array_map(function (array $row, int $index): array {
            [$name, $status] = $row;
            $slug = str($name)->slug();

            return [
                'name' => $name,
                'email' => $slug.'@employers.test',
                'contact' => 'Hiring, '.$name,
                'phone' => '+357 26 '.str_pad((string) (100000 + $index), 6, '0', STR_PAD_LEFT),
                'status' => $status,
            ];
        }, $rows, array_keys($rows));
    }
}
