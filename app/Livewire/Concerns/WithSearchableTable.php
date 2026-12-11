<?php

namespace App\Livewire\Concerns;

use Livewire\WithPagination;

trait WithSearchableTable
{
    use WithPagination;

    public string $search = '';

    public int $perPage = 10;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function updatedFilter(): void
    {
        if (property_exists($this, 'filter')) {
            $this->resetPage();
        }
    }
}
