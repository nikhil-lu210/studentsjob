<?php

namespace App\Livewire\Institute\Settings;

use App\Enums\Role;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\User;
use App\Notifications\AccountCredentials;
use App\Support\Notifications\PortalNotifier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class Staff extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $inviteEmail = '';

    public string $inviteName = '';

    public string $invitePassword = '';

    public function addStaff(): void
    {
        $institutionId = $this->institutionId();

        $data = $this->validate([
            'inviteEmail' => ['required', 'email', 'max:255'],
            'inviteName' => ['required', 'string', 'max:255'],
            'invitePassword' => ['nullable', 'string', Password::defaults()],
        ]);

        $existing = User::query()->where('email', $data['inviteEmail'])->first();

        if ($existing) {
            if ($existing->id === Auth::id()) {
                $this->addError('inviteEmail', __('You are already signed in.'));

                return;
            }

            $existing->update(['institution_id' => $institutionId]);
            $existing->syncRoles([Role::Institute->value]);
            $user = $existing;
        } else {
            if ($data['invitePassword'] === null || $data['invitePassword'] === '') {
                $this->addError('invitePassword', __('A password is required for new users.'));

                return;
            }

            $user = User::query()->create([
                'name' => $data['inviteName'],
                'email' => $data['inviteEmail'],
                'password' => $data['invitePassword'],
                'institution_id' => $institutionId,
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
            $user->assignRole(Role::Institute->value);
            app(PortalNotifier::class)->send($user, new AccountCredentials(
                $data['invitePassword'],
                __('Career Office'),
                Auth::user()?->institution?->name,
            ));
        }

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['institution_id' => $institutionId])
            ->log('institute.staff.added');

        $this->reset(['inviteEmail', 'inviteName', 'invitePassword']);
        $this->toast(__('Staff user added.'));
    }

    public function removeStaff(int $userId): void
    {
        if ($userId === Auth::id()) {
            $this->toast(__('You cannot remove yourself.'));

            return;
        }

        $user = User::query()
            ->where('institution_id', $this->institutionId())
            ->whereKey($userId)
            ->firstOrFail();

        if (! $user->hasRole(Role::Institute->value)) {
            abort(403);
        }

        $user->update(['institution_id' => null]);
        $user->syncRoles([]);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->log('institute.staff.removed');

        $this->toast(__('Staff access removed.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $term = trim($this->search);

        $staff = User::query()
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, fn ($q) => $q->where('institution_id', $institutionId))
            ->role(Role::Institute->value)
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->orderBy('name')
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.institute.settings.staff',
            'settings-staff',
            'Settings',
            'Staff users',
            compact('staff'),
            'Career Office',
        );
    }
}
