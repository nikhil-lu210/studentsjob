<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Support\Demo\DemoCatalog;
use Illuminate\Support\Collection;
use Livewire\Component;

class Students extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public bool $drawerOpen = false;

    public bool $modalOpen = false;

    public ?string $selectedId = null;

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', request()->query('section', request()->query('action', 'all')));

        if (in_array($this->filter, ['create', 'onboard'], true)) {
            $this->modalOpen = true;
        }
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function openDrawer(?string $id = null): void
    {
        $this->selectedId = $id;
        $this->drawerOpen = true;
    }

    public function openModal(): void
    {
        $this->modalOpen = true;
    }

    public function render()
    {
        $all = collect(DemoCatalog::students());
        $term = trim($this->search);

        $filtered = $all
            ->when($this->filter === 'term-time', fn (Collection $items) => $items->where('filter', 'term-time'))
            ->when($this->filter === 'alumni', fn (Collection $items) => $items->where('filter', 'alumni'))
            ->when($term !== '', function (Collection $items) use ($term): Collection {
                $needle = mb_strtolower($term);

                return $items->filter(function (array $student) use ($needle): bool {
                    return str_contains(mb_strtolower($student['name'] ?? ''), $needle)
                        || str_contains(mb_strtolower($student['id'] ?? ''), $needle)
                        || str_contains(mb_strtolower($student['cohort'] ?? ''), $needle);
                });
            });

        $students = $this->paginateCollection($filtered);

        return $this->portalView(
            'livewire.admin.students',
            'students',
            'Students',
            'Students Workspace',
            [
                'students' => $students,
                'allStudents' => $all,
            ],
            'Platform Root',
        );
    }
}