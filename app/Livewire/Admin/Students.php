<?php

namespace App\Livewire\Admin;

use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\StudentProfile;
use Livewire\Component;

class Students extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public function mount(): void
    {
        $filter = (string) request()->query('filter', 'all');
        $this->filter = in_array($filter, ['all', 'pending', 'alumni'], true) ? $filter : 'all';
    }

    public function render()
    {
        $term = trim($this->search);

        $students = StudentProfile::query()
            ->with(['user.roles', 'institution', 'program'])
            ->when($this->filter === 'pending', fn ($query) => $query->where('documents_status', DocumentsStatus::Pending))
            ->when($this->filter === 'alumni', fn ($query) => $query->whereHas(
                'user.roles',
                fn ($roles) => $roles->where('name', Role::Alumni->value),
            ))
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('student_id', 'like', $like)
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $like)->orWhere('email', 'like', $like))
                        ->orWhereHas('institution', fn ($institution) => $institution->where('name', 'like', $like))
                        ->orWhereHas('program', fn ($program) => $program->where('name', 'like', $like));
                });
            })
            ->latest('id')
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.admin.students',
            $this->navKey(),
            'Students',
            'All Students',
            ['students' => $students],
            'Super Admin',
        );
    }

    protected function navKey(): string
    {
        return match ($this->filter) {
            'pending' => 'students-pending',
            'alumni' => 'students-alumni',
            default => 'students',
        };
    }
}
