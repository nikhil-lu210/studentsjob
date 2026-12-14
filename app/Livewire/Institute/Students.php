<?php

namespace App\Livewire\Institute;

use App\Enums\DocumentsStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\StudentProfile;
use App\Support\Academic\SyncStudentLifecycle;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Students extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $term = trim($this->search);

        $profiles = StudentProfile::query()
            ->with('user')
            ->forInstitution($institutionId)
            ->when($this->filter !== 'all', function ($query): void {
                $status = DocumentsStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $query->where('documents_status', $status);
                }
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('student_id', 'like', $like)
                        ->orWhereHas('user', function ($user) use ($like): void {
                            $user->where('name', 'like', $like)
                                ->orWhere('email', 'like', $like);
                        });
                });
            })
            ->latest()
            ->paginate($this->perPage);

        $lifecycle = app(SyncStudentLifecycle::class);
        $profiles->getCollection()->each(function (StudentProfile $profile) use ($lifecycle): void {
            $lifecycle->promoteIfFinished($profile);
        });

        return $this->portalView(
            'livewire.institute.students',
            'students',
            'Students',
            'Directory',
            compact('profiles'),
            'Career Office',
        );
    }
}
