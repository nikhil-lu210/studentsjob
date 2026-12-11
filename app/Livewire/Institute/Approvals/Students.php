<?php

namespace App\Livewire\Institute\Approvals;

use App\Enums\DocumentsStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Students extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $profiles = StudentProfile::query()
            ->with(['user', 'degreeType', 'program', 'academicSession'])
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, function ($q) use ($institutionId): void {
                $q->where('documents_status', DocumentsStatus::Pending)
                    ->where(function ($query) use ($institutionId): void {
                        $query->where('institution_id', $institutionId)
                            ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
                    });
            })
            ->when(trim($this->search) !== '', function ($q): void {
                $like = '%'.trim($this->search).'%';
                $q->where(function ($inner) use ($like): void {
                    $inner->where('student_id', 'like', $like)
                        ->orWhereHas('user', function ($user) use ($like): void {
                            $user->where('name', 'like', $like)
                                ->orWhere('email', 'like', $like);
                        })
                        ->orWhereHas('program', fn ($program) => $program->where('name', 'like', $like))
                        ->orWhereHas('degreeType', fn ($degree) => $degree->where('name', 'like', $like));
                });
            })
            ->latest('profile_completed_at')
            ->latest('id')
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.institute.approvals.students',
            'approvals-students',
            'Approvals',
            'Students',
            compact('profiles'),
            'Career Office',
        );
    }
}
