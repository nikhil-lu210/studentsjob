<?php

namespace App\Livewire\Employer;

use App\Actions\Employer\RequestEmployerCollaboration;
use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\Institution;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CollaborateInstitute extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public function request(int $institutionId, RequestEmployerCollaboration $request): void
    {
        $employer = Auth::user()?->employer;

        if ($employer === null) {
            abort(403);
        }

        $institution = Institution::query()->whereKey($institutionId)->where('is_active', true)->firstOrFail();
        $this->toast($request->handle($employer, $institution, Auth::user()));
    }

    public function render()
    {
        $employerId = Auth::user()?->employer?->id;
        $term = trim($this->search);

        $institutions = Institution::query()
            ->where('is_active', true)
            ->when($employerId === null, fn ($query) => $query->whereRaw('1 = 0'))
            ->when($employerId !== null, function ($query) use ($employerId): void {
                $query->whereDoesntHave('employerCollaborations', function ($collaboration) use ($employerId): void {
                    $collaboration->where('employer_id', $employerId)
                        ->whereIn('status', [
                            EmployerInstitutionStatus::Accepted,
                            EmployerInstitutionStatus::Pending,
                        ]);
                });
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('name', 'like', $like)
                        ->orWhere('domain', 'like', $like)
                        ->orWhere('support_email', 'like', $like);
                });
            })
            ->orderBy('name')
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.employer.collaborate-institute',
            'institutes-collaborate',
            'Institutes',
            'Collaborate New',
            ['institutions' => $institutions],
            'Employer Portal',
        );
    }
}
