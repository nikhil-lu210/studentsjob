<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\Institution;
use App\Support\Admin\InstitutionCohortStats;
use Livewire\Component;

class Institutes extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public bool $statsOpen = false;

    public ?int $statsInstitutionId = null;

    public function updatedStatsOpen(bool $open): void
    {
        if (! $open) {
            $this->statsInstitutionId = null;
        }
    }

    public function openStudentStats(int $institutionId): void
    {
        Institution::query()->whereKey($institutionId)->firstOrFail();
        $this->statsInstitutionId = $institutionId;
        $this->statsOpen = true;
    }

    public function mount(): void
    {
        $filter = (string) request()->query('filter', 'all');
        $this->filter = in_array($filter, ['all', 'active', 'inactive'], true) ? $filter : 'all';
    }

    public function render()
    {
        $term = trim($this->search);

        $institutions = Institution::query()
            ->withCount('students')
            ->when($this->filter === 'active', fn ($query) => $query->where('is_active', true))
            ->when($this->filter === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('name', 'like', $like)
                        ->orWhere('domain', 'like', $like)
                        ->orWhere('support_email', 'like', $like);
                });
            })
            ->orderBy('name')
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.admin.institutes',
            $this->navKey(),
            'Institutes',
            'All Institutes',
            ['institutions' => $institutions, 'cohort' => $this->cohort()],
            'Super Admin',
        );
    }

    protected function navKey(): string
    {
        return match ($this->filter) {
            'active' => 'institutes-active',
            'inactive' => 'institutes-inactive',
            default => 'institutes',
        };
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function cohort(): ?array
    {
        if (! $this->statsOpen || $this->statsInstitutionId === null) {
            return null;
        }

        $institution = Institution::query()->find($this->statsInstitutionId);

        return $institution === null ? null : app(InstitutionCohortStats::class)->forInstitution($institution);
    }
}
