<?php

namespace App\Actions\Employer;

use App\Enums\Role;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\User;
use App\Notifications\StudentPartnerAnnouncement;
use App\Support\Notifications\PortalNotifier;
use Spatie\Permission\Models\Role as RoleModel;

class NotifyInstitutionStudentsOfPartner
{
    public function __construct(protected PortalNotifier $notifier) {}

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

        $this->notifier->send($students, new StudentPartnerAnnouncement($employer, $institution));
    }
}
