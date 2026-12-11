<?php

namespace App\Livewire\Institute\Approvals;

use App\Enums\DocumentsStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\StudentProfile;
use App\Services\Student\StudentDocumentReviewer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Students extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public bool $drawerOpen = false;

    public ?int $selectedProfileId = null;

    public string $rejectionReason = '';

    public function openDrawer(int $profileId): void
    {
        $this->selectedProfileId = $profileId;
        $this->rejectionReason = '';
        $this->resetErrorBag();
        $this->drawerOpen = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
        $this->selectedProfileId = null;
        $this->rejectionReason = '';
        $this->resetErrorBag();
    }

    public function approve(int $profileId, StudentDocumentReviewer $reviewer): void
    {
        $profile = $this->scopedProfile($profileId);
        $reviewer->approve(Auth::user(), $profile);
        $this->closeDrawer();
        $this->toast(__('Documents approved.'));
    }

    public function reject(int $profileId, StudentDocumentReviewer $reviewer): void
    {
        try {
            $profile = $this->scopedProfile($profileId);
            $reviewer->reject(Auth::user(), $profile, $this->rejectionReason);
        } catch (ValidationException $exception) {
            $this->addError('reason', $exception->errors()['reason'][0] ?? __('A reason is required.'));

            return;
        }

        $this->closeDrawer();
        $this->toast(__('Documents rejected.'));
    }

    protected function scopedProfile(int $profileId): StudentProfile
    {
        $institutionId = $this->institutionId();

        return StudentProfile::query()
            ->where('documents_status', DocumentsStatus::Pending)
            ->where(function ($query) use ($institutionId): void {
                $query->where('institution_id', $institutionId)
                    ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
            })
            ->with('user')
            ->findOrFail($profileId);
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $profiles = StudentProfile::query()
            ->with('user')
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
                        });
                });
            })
            ->latest()
            ->paginate($this->perPage);

        $selected = null;
        if ($this->selectedProfileId !== null && $institutionId !== null) {
            $selected = StudentProfile::query()
                ->with('user')
                ->where('documents_status', DocumentsStatus::Pending)
                ->where(function ($query) use ($institutionId): void {
                    $query->where('institution_id', $institutionId)
                        ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
                })
                ->find($this->selectedProfileId);
        }

        return $this->portalView(
            'livewire.institute.approvals.students',
            'approvals-students',
            'Approvals',
            'Students',
            compact('profiles', 'selected'),
            'Career Office',
        );
    }
}