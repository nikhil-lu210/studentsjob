<?php

namespace App\Livewire\Institute;

use App\Enums\Role;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Notifications\AccountCredentials;
use App\Support\Notifications\PortalNotifier;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use Spatie\Permission\Models\Role as RoleModel;

class AssignStudent extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    public string $name = '';

    public string $emailLocal = '';

    public string $studentId = '';

    public string $password = '';

    public function save(): void
    {
        $institution = Auth::user()?->institution;
        $domain = Str::lower(trim((string) $institution?->domain));

        if ($institution === null || $domain === '') {
            $this->addError('emailLocal', __('Set your institution email domain before assigning a student.'));

            return;
        }

        $this->emailLocal = Str::lower(trim($this->emailLocal));
        $this->name = trim($this->name);
        $this->studentId = trim($this->studentId);

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'emailLocal' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9](?:[a-z0-9._+-]*[a-z0-9])?$/'],
            'studentId' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $email = $this->emailLocal.'@'.$domain;

        if (User::query()->where('email', $email)->exists()) {
            $this->addError('emailLocal', __('That email is already registered.'));

            return;
        }

        foreach (StudentProfile::studentIdUniquenessErrors($this->studentId) as $field => $messages) {
            foreach ($messages as $message) {
                $this->addError($field === 'student_id' ? 'studentId' : $field, $message);
            }
        }

        if ($this->getErrorBag()->isNotEmpty()) {
            return;
        }

        $user = DB::transaction(function () use ($institution, $email): User {
            $user = User::query()->create([
                'name' => $this->name,
                'email' => $email,
                'password' => $this->password,
                'institution_id' => $institution->id,
                'email_verified_at' => now(),
            ]);

            RoleModel::findOrCreate(Role::Student->value);
            $user->assignRole(Role::Student->value);

            $profile = StudentProfile::query()->create([
                'user_id' => $user->id,
                'institution_id' => $institution->id,
                'student_id' => $this->studentId,
            ]);

            activity()
                ->causedBy(Auth::user())
                ->performedOn($profile)
                ->withProperties(['email' => $email])
                ->log('institute.student.assigned');

            return $user;
        });

        app(PortalNotifier::class)->send($user, new AccountCredentials(
            temporaryPassword: $this->password,
            accountLabel: __('student'),
            detail: $institution->name,
        ));

        $profile = $user->studentProfile;
        $this->toast(__('Student assigned. Sign-in details were emailed.'));
        $this->redirect(route('institute.students.show', $profile), navigate: true);
    }

    public function render()
    {
        $domain = Auth::user()?->institution?->domain;

        return $this->portalView(
            'livewire.institute.assign-student',
            'students-assign',
            'Students',
            'Assign New',
            ['domain' => $domain],
            'Career Office',
        );
    }
}
