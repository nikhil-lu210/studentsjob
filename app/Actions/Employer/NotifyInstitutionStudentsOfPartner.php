<?php

namespace App\Actions\Employer;

use App\Enums\Role;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\User;
use App\Notifications\StudentPartnerAnnouncement;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role as RoleModel;

class NotifyInstitutionStudentsOfPartner
{
    public function handle(Employer $employer, Institution $institution): void
    {
        $roles = collect([Role::Student->value, Role::Alumni->value])
            ->filter(fn (string $role) => RoleModel::query()->where('name', $role)->where('guard_name', 'web')->exists())
            ->values()
            ->all();

        if ($roles === []) {
            return;
        }

        $students = User::query()
            ->role($roles)
            ->whereHas('studentProfile', fn ($query) => $query->where('institution_id', $institution->id))
            ->get();

        if ($students->isEmpty()) {
            return;
        }

        $notice = new StudentPartnerAnnouncement($employer, $institution);

        try {
            config(['mail.mailers.smtp.timeout' => 3]);
            Notification::send($students, $notice);
        } catch (\Throwable $exception) {
            report($exception);
        }
    }
}
