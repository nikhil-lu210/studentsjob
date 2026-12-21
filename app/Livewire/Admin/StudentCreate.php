<?php

namespace App\Livewire\Admin;

use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Institution;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\AccountCredentials;
use App\Support\Notifications\PortalNotifier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Spatie\Permission\Models\Role as RoleModel;

class StudentCreate extends Component
{
    use InteractsWithPortal;

    public string $institutionId = '';

    public string $name = '';

    public string $emailLocal = '';

    public string $studentId = '';

    public string $password = '';

    public function save(): void
    {
        $this->emailLocal = Str::lower(trim($this->emailLocal));

        $this->validate([
            'institutionId' => ['required', 'integer', Rule::exists('institutions', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'max:255'],
            'emailLocal' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9](?:[a-z0-9._+-]*[a-z0-9])?$/'],
            'studentId' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $institution = Institution::query()->findOrFail((int) $this->institutionId);
        $domain = Str::lower(trim((string) $institution->domain));

        if ($domain === '') {
            $this->addError('institutionId', __('This institute has no email domain yet.'));

            return;
        }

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

        $profile = DB::transaction(function () use ($institution, $email): StudentProfile {
            $user = User::query()->create([
                'name' => trim($this->name),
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
                'student_id' => trim($this->studentId),
            ]);

            activity()
                ->causedBy(Auth::user())
                ->performedOn($profile)
                ->withProperties(['email' => $email])
                ->log('student.created');

            return $profile;
        });

        app(PortalNotifier::class)->send($profile->user, new AccountCredentials(
            temporaryPassword: $this->password,
            accountLabel: __('student'),
            detail: $institution->name,
        ));

        $this->toast(__('Student created. Sign-in details were emailed.'));
        $this->redirect(route('admin.students.show', $profile), navigate: true);
    }

    public function render()
    {
        return $this->portalView(
            'livewire.admin.student-create',
            'students-create',
            'Students',
            __('Create student'),
            [
                'institutions' => Institution::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'domain']),
            ],
            'Super Admin',
        );
    }
}
