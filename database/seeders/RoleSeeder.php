<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role as RoleModel;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (Role::cases() as $role) {
            RoleModel::findOrCreate($role->value);
        }

        $nupId = Institution::query()->where('slug', 'nup')->value('id');
        $institutionId = $nupId ?? Institution::query()->orderBy('id')->value('id');

        $demos = [
            ['name' => 'Alex Mercer', 'email' => 'student@studentsjob.work', 'role' => Role::Student, 'institution_id' => null],
            ['name' => 'Jordan Lee', 'email' => 'alumni@studentsjob.work', 'role' => Role::Alumni, 'institution_id' => null],
            ['name' => 'Northwind Recruiter', 'email' => 'employer@studentsjob.work', 'role' => Role::Employer, 'institution_id' => null],
            ['name' => 'Career Office', 'email' => 'institute@studentsjob.work', 'role' => Role::Institute, 'institution_id' => $institutionId],
            ['name' => 'Platform Root', 'email' => 'admin@studentsjob.work', 'role' => Role::Superadmin, 'institution_id' => null],
            ['name' => 'NUP Career Office', 'email' => 'career@nup.ac.cy', 'role' => Role::Institute, 'institution_id' => $nupId, 'password' => '12345678'],
        ];

        foreach ($demos as $demo) {
            $user = User::query()->updateOrCreate(
                ['email' => $demo['email']],
                [
                    'name' => $demo['name'],
                    'password' => $demo['password'] ?? 'password',
                    'email_verified_at' => now(),
                    'institution_id' => $demo['institution_id'],
                ],
            );

            $user->syncRoles([$demo['role']->value]);
        }

        Institution::query()
            ->where('is_active', true)
            ->where('slug', '!=', 'nup')
            ->orderBy('id')
            ->each(function (Institution $institution): void {
                $user = User::query()->updateOrCreate(
                    ['email' => 'career@'.$institution->domain],
                    [
                        'name' => $institution->name.' Career Office',
                        'password' => '12345678',
                        'email_verified_at' => now(),
                        'institution_id' => $institution->id,
                    ],
                );

                $user->syncRoles([Role::Institute->value]);
            });
    }
}
