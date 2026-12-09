<?php

namespace App\Livewire\Institute;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FirstSemester extends Component
{
    use InteractsWithPortal;

    public function toggle(int $id): void
    {
        $profile = StudentProfile::query()->with('user')->findOrFail($id);
        $profile->forceFill([
            'is_first_semester' => ! $profile->is_first_semester,
        ])->save();

        activity()
            ->performedOn($profile)
            ->causedBy(Auth::user())
            ->withProperties(['is_first_semester' => $profile->is_first_semester])
            ->log('student.first_semester_updated');

        $this->toast(__('First-semester flag updated.'));
    }

    public function render()
    {
        $students = StudentProfile::query()
            ->with('user')
            ->whereNotNull('profile_completed_at')
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get();

        return $this->portalView(
            'livewire.institute.first-semester',
            'first-semester',
            'First semester',
            'First-semester flags',
            ['students' => $students],
            'Institute Admin',
        );
    }
}
