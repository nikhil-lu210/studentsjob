<?php

namespace App\Livewire\Employer;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Support\Demo\DemoCatalog;
use Illuminate\Support\Collection;
use Livewire\Component;

class Institutes extends Component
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
        $employers = collect(DemoCatalog::employers());
        $all = collect(DemoCatalog::institutes());
        $term = trim($this->search);

        $filtered = $all->when($term !== '', function (Collection $items) use ($term): Collection {
            $needle = mb_strtolower($term);

            return $items->filter(function (array $institute) use ($needle): bool {
                return str_contains(mb_strtolower($institute['name'] ?? ''), $needle)
                    || str_contains(mb_strtolower($institute['id'] ?? ''), $needle);
            });
        });

        $institutes = $this->paginateCollection($filtered);
        $org = $employers->firstWhere('status', 'approved') ?? $employers->first();
        $approvedCount = $all->where('status', 'active')->count();

        return $this->portalView(
            'livewire.employer.institutes',
            'institutes',
            'Institutes',
            'Institutes Workspace',
            [
                'institutes' => $institutes,
                'allInstitutes' => $all,
                'employers' => $employers,
                'org' => $org,
                'approvedCount' => $approvedCount,
            ],
            'Institute Admin',
        );
    }
}