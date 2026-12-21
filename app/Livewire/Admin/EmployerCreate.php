<?php

namespace App\Livewire\Admin;

use App\Enums\EmployerApprovalStatus;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Employer;
use App\Models\User;
use App\Notifications\AccountCredentials;
use App\Support\Notifications\PortalNotifier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Spatie\Permission\Models\Role as RoleModel;

class EmployerCreate extends Component
{
    use InteractsWithPortal;

    public string $companyName = '';

    public string $registrationId = '';

    public string $phone = '';

    public string $contactName = '';

    public string $email = '';

    public string $password = '';

    public function save(): void
    {
        $this->email = Str::lower(trim($this->email));

        $this->validate([
            'companyName' => ['required', 'string', 'min:2', 'max:255'],
            'registrationId' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'min:5', 'max:40'],
            'contactName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $employer = DB::transaction(function (): Employer {
            $user = User::query()->create([
                'name' => trim($this->contactName),
                'email' => $this->email,
                'password' => $this->password,
                'email_verified_at' => now(),
            ]);

            RoleModel::findOrCreate(Role::Employer->value);
            $user->assignRole(Role::Employer->value);

            $employer = Employer::query()->create([
                'user_id' => $user->id,
                'company_name' => trim($this->companyName),
                'registration_id' => trim($this->registrationId),
                'phone' => trim($this->phone),
                'approval_status' => EmployerApprovalStatus::Approved,
                'reviewed_at' => now(),
                'reviewed_by' => Auth::id(),
            ]);

            activity()
                ->causedBy(Auth::user())
                ->performedOn($employer)
                ->log('employer.created');

            return $employer;
        });

        app(PortalNotifier::class)->send($employer->user, new AccountCredentials(
            temporaryPassword: $this->password,
            accountLabel: __('employer'),
            detail: $employer->company_name,
        ));

        $this->toast(__('Employer created. Sign-in details were emailed.'));
        $this->redirect(route('admin.employers.show', $employer), navigate: true);
    }

    public function render()
    {
        return $this->portalView(
            'livewire.admin.employer-create',
            'employers-create',
            'Employers',
            __('Create employer'),
            [],
            'Super Admin',
        );
    }
}
