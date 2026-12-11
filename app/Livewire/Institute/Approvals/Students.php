<?php

namespace App\Livewire\Institute\Approvals;

use App\Enums\DocumentsStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\StudentProfile;
use App\Services\Student\StudentDocumentReviewer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Students extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    public bool $drawerOpen = false;

    public ?int $selectedProfileId = null;

    public string $rejectionReason = '';

    public function openDrawer(int $profileId): void
    {
        $this->selectedProfileId = $profileId;
        $this->rejectionReason = '';
        $this->drawerOpen = true;
    }

    public function approve(int $profileId, StudentDocumentReviewer $reviewer): void
    {
        $profile = $this->scopedProfile($profileId);
        $reviewer->approve(Auth::user(), $profile);
        $this->drawerOpen = false;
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

        $this->drawerOpen = false;
        $this->rejectionReason = '';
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

        $profiles = collect();

        if ($institutionId !== null) {
            $profiles = StudentProfile::query()
                ->with('user')
                ->where('documents_status', DocumentsStatus::Pending)
                ->where(function ($query) use ($institutionId): void {
                    $query->where('institution_id', $institutionId)
                        ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
                })
                ->latest()
                ->get();
        }

        $selected = $this->selectedProfileId
            ? $profiles->firstWhere('id', $this->selectedProfileId)
            : null;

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