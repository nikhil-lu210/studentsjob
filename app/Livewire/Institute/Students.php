<?php

namespace App\Livewire\Institute;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Students extends Component
{
    use InteractsWithPortal;

    public string $search = '';

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $profiles = collect();

        if ($institutionId !== null) {
            $term = trim($this->search);

            $profiles = StudentProfile::query()
                ->with('user')
                ->where(function ($query) use ($institutionId): void {
                    $query->where('institution_id', $institutionId)
                        ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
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
                ->limit(100)
                ->get();
        }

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