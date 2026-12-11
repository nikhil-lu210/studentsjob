<?php

namespace App\Livewire\Institute\Settings;

use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\InstitutionEmailDomain;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Domains extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $newDomain = '';

    public function addDomain(): void
    {
        $institutionId = $this->institutionId();

        $data = $this->validate([
            'newDomain' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9.-]+$/i'],
        ]);

        $domain = strtolower(trim($data['newDomain']));

        if (InstitutionEmailDomain::query()->where('domain', $domain)->exists()) {
            throw ValidationException::withMessages([
                'newDomain' => [__('That domain is already registered on the platform.')],
            ]);
        }

        InstitutionEmailDomain::query()->create([
            'institution_id' => $institutionId,
            'domain' => $domain,
            'is_active' => true,
        ]);

        activity()
            ->causedBy(Auth::user())
            ->withProperties(['domain' => $domain, 'institution_id' => $institutionId])
            ->log('institute.domain.added');

        $this->newDomain = '';
        $this->toast(__('Domain added.'));
    }

    public function toggle(int $domainId): void
    {
        $record = InstitutionEmailDomain::query()
            ->where('institution_id', $this->institutionId())
            ->findOrFail($domainId);

        $record->update(['is_active' => ! $record->is_active]);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($record)
            ->withProperties(['is_active' => $record->is_active])
            ->log('institute.domain.toggled');

        $this->toast(__('Domain updated.'));
    }

    public function delete(int $domainId): void
    {
        $record = InstitutionEmailDomain::query()
            ->where('institution_id', $this->institutionId())
            ->findOrFail($domainId);

        $domain = $record->domain;
        $record->delete();

        activity()
            ->causedBy(Auth::user())
            ->withProperties(['domain' => $domain, 'institution_id' => $this->institutionId()])
            ->log('institute.domain.deleted');

        $this->toast(__('Domain removed.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $term = trim($this->search);

        $domains = InstitutionEmailDomain::query()
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, fn ($q) => $q->where('institution_id', $institutionId))
            ->when($term !== '', fn ($q) => $q->where('domain', 'like', '%'.$term.'%'))
            ->orderBy('domain')
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.institute.settings.domains',
            'settings-domains',
            'Settings',
            'Email domains',
            compact('domains'),
            'Career Office',
        );
    }
}
