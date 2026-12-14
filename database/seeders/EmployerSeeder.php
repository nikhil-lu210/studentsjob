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

        $nup = Institution::query()->where('slug', 'nup')->first();
        $reviewerId = User::query()->where('email', 'career@nup.ac.cy')->value('id');

        foreach ($this->companies() as $index => $company) {
            $status = match (true) {
                $index >= 23 => EmployerApprovalStatus::Rejected,
                $index >= 20 => EmployerApprovalStatus::Pending,
                default => EmployerApprovalStatus::Approved,
            };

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
    }

    /**
     * @return list<array{name: string, email: string, contact: string, phone: string}>
     */
    public function companies(): array
    {
        $names = [
            'Blue Jetty Cafe',
            'Coral Bay Inn',
            'Kings Avenue Books',
            'Aphrodite Beach Resort',
            'Harbour Mart',
            'Sunset Wraps',
            'Limanaki Sports',
            'Ayia Therma Spa',
            'Paphos Old Town Bakery',
            'Kato Paphos Pharmacy',
            'Chloraka Market',
            'Geroskipou Hotel',
            'Tombs of the Kings Tours',
            'Paphos Aquarium',
            'Cyprus Tech Labs',
            'Mediterranean Dental',
            'Olive Press Restaurant',
            'Seafront Rentals',
            'Paphos Language Studio',
            'Paphos Bike Hire',
            'Stone House Gallery',
            'Petra Restaurant',
            'White River Waterpark',
            'Columbia Beach Hotel',
            'Student Print Shop',
        ];

        return array_map(function (string $name, int $index): array {
            $slug = str($name)->slug();

            return [
                'name' => $name,
                'email' => $slug.'@employers.test',
                'contact' => 'Hiring, '.$name,
                'phone' => '+357 26 '.str_pad((string) (100000 + $index), 6, '0', STR_PAD_LEFT),
            ];
        }, $names, array_keys($names));
    }
}
