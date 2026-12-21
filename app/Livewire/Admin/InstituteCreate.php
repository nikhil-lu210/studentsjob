<?php

namespace App\Livewire\Admin;

use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Institution;
use App\Models\User;
use App\Notifications\AccountCredentials;
use App\Support\Notifications\PortalNotifier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Spatie\Permission\Models\Role as RoleModel;

class InstituteCreate extends Component
{
    use InteractsWithPortal;

    public string $name = '';

    public string $domain = '';

    public string $supportLabel = '';

    public string $officerName = '';

    public string $officerEmailLocal = '';

    public string $password = '';

    public function save(): void
    {
        $this->domain = Str::lower(ltrim(trim($this->domain), '@'));
        $this->officerEmailLocal = Str::lower(trim($this->officerEmailLocal));

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'domain' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?$/', Rule::unique(Institution::class, 'domain')],
            'supportLabel' => ['nullable', 'string', 'max:255'],
            'officerName' => ['required', 'string', 'max:255'],
            'officerEmailLocal' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9](?:[a-z0-9._+-]*[a-z0-9])?$/'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $officerEmail = $this->officerEmailLocal.'@'.$this->domain;

        if (User::query()->where('email', $officerEmail)->exists()) {
            $this->addError('officerEmailLocal', __('That email is already registered.'));

            return;
        }

        $institution = DB::transaction(function () use ($officerEmail): Institution {
            $base = Str::slug($this->name);
            $base = $base !== '' ? $base : 'institute';
            $slug = $base;
            $suffix = 2;

            while (Institution::query()->where('slug', $slug)->exists()) {
                $slug = $base.'-'.$suffix;
                $suffix++;
            }

            $institution = Institution::query()->create([
                'name' => trim($this->name),
                'slug' => $slug,
                'domain' => $this->domain,
                'is_active' => true,
                'support_email' => $officerEmail,
                'support_label' => trim($this->supportLabel) !== '' ? trim($this->supportLabel) : null,
            ]);

            $officer = User::query()->create([
                'name' => trim($this->officerName),
                'email' => $officerEmail,
                'password' => $this->password,
                'institution_id' => $institution->id,
                'email_verified_at' => now(),
            ]);

            RoleModel::findOrCreate(Role::Institute->value);
            $officer->assignRole(Role::Institute->value);

            activity()
                ->causedBy(Auth::user())
                ->performedOn($institution)
                ->withProperties(['officer_id' => $officer->id])
                ->log('institute.created');

            return $institution;
        });

        $officer = User::query()->where('email', $officerEmail)->first();

        if ($officer !== null) {
            app(PortalNotifier::class)->send($officer, new AccountCredentials(
                temporaryPassword: $this->password,
                accountLabel: __('career office'),
                detail: $institution->name,
            ));
        }

        $this->toast(__('Institute created. Sign-in details were emailed.'));
        $this->redirect(route('admin.institutes.show', $institution), navigate: true);
    }

    public function render()
    {
        return $this->portalView(
            'livewire.admin.institute-create',
            'institutes-create',
            'Institutes',
            __('Create institute'),
            [],
            'Super Admin',
        );
    }
}
