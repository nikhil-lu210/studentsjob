<?php

namespace App\Livewire\Admin;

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
        $all = collect(DemoCatalog::institutes());
        $term = trim($this->search);

        $filtered = $all
            ->when($this->filter === 'pending', fn (Collection $items) => $items->where('status', 'pending'))
            ->when($this->filter === 'active', fn (Collection $items) => $items->where('status', 'active'))
            ->when($term !== '', function (Collection $items) use ($term): Collection {
                $needle = mb_strtolower($term);

                return $items->filter(function (array $institute) use ($needle): bool {
                    return str_contains(mb_strtolower($institute['name'] ?? ''), $needle)
                        || str_contains(mb_strtolower($institute['id'] ?? ''), $needle);
                });
            });

        $institutes = $this->paginateCollection($filtered);
        $selected = $this->selectedId ? $all->firstWhere('id', $this->selectedId) : null;

        return $this->portalView(
            'livewire.admin.institutes',
            'institutes',
            'Institutes',
            'Institutes Workspace',
            [
                'institutes' => $institutes,
                'selected' => $selected,
            ],
            'Platform Root',
        );
    }
}