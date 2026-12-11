<?php

namespace App\Livewire\Employer;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Support\Demo\DemoCatalog;
use Illuminate\Support\Collection;
use Livewire\Component;

class Candidates extends Component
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
        $all = collect(DemoCatalog::candidates());
        $term = trim($this->search);

        $filtered = $all
            ->when($this->filter !== 'all', fn (Collection $items) => $items->where('stage', $this->filter))
            ->when($term !== '', function (Collection $items) use ($term): Collection {
                $needle = mb_strtolower($term);

                return $items->filter(function (array $candidate) use ($needle): bool {
                    return str_contains(mb_strtolower($candidate['name'] ?? ''), $needle)
                        || str_contains(mb_strtolower($candidate['program'] ?? ''), $needle)
                        || str_contains(mb_strtolower($candidate['seal'] ?? ''), $needle)
                        || str_contains(mb_strtolower($candidate['id'] ?? ''), $needle);
                });
            });

        $candidates = $this->paginateCollection($filtered);
        $selected = $this->selectedId ? $all->firstWhere('id', $this->selectedId) : null;

        return $this->portalView(
            'livewire.employer.candidates',
            'candidates',
            'Candidates',
            'Candidates Workspace',
            [
                'candidates' => $candidates,
                'selected' => $selected,
                'counts' => [
                    'all' => $all->count(),
                    'new' => $all->where('stage', 'new')->count(),
                    'shortlisted' => $all->where('stage', 'shortlisted')->count(),
                    'interview' => $all->where('stage', 'interview')->count(),
                ],
            ],
            'Employer Portal',
        );
    }
}