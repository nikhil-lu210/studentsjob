<?php

namespace App\Livewire\Institute\Academic;

use App\Enums\AcademicPeriodKind;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\AcademicPeriod;
use App\Models\AcademicTerm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Calendar extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public bool $termModalOpen = false;

    public ?int $editingTermId = null;

    public string $termName = '';

    public string $termStartsOn = '';

    public string $termEndsOn = '';

    public bool $termIsActive = true;

    public bool $periodModalOpen = false;

    public ?int $periodTermId = null;

    public ?int $editingPeriodId = null;

    public string $periodLabel = '';

    public string $periodKind = 'teaching';

    public string $periodStartsOn = '';

    public string $periodEndsOn = '';

    public function openCreateTerm(): void
    {
        $this->resetTermForm();
        $this->termModalOpen = true;
    }

    public function openEditTerm(int $termId): void
    {
        $term = $this->scopedTerm($termId);
        $this->editingTermId = $term->id;
        $this->termName = $term->name;
        $this->termStartsOn = $term->starts_on->toDateString();
        $this->termEndsOn = $term->ends_on->toDateString();
        $this->termIsActive = $term->is_active;
        $this->termModalOpen = true;
    }

    public function saveTerm(): void
    {
        $institutionId = $this->institutionId();

        $data = $this->validate([
            'termName' => ['required', 'string', 'max:255'],
            'termStartsOn' => ['required', 'date'],
            'termEndsOn' => ['required', 'date', 'after_or_equal:termStartsOn'],
            'termIsActive' => ['boolean'],
        ]);

        if ($this->editingTermId) {
            $term = $this->scopedTerm($this->editingTermId);
            $term->update([
                'name' => $data['termName'],
                'starts_on' => $data['termStartsOn'],
                'ends_on' => $data['termEndsOn'],
                'is_active' => $data['termIsActive'],
            ]);
        } else {
            AcademicTerm::query()->create([
                'institution_id' => $institutionId,
                'name' => $data['termName'],
                'starts_on' => $data['termStartsOn'],
                'ends_on' => $data['termEndsOn'],
                'is_active' => $data['termIsActive'],
            ]);
        }

        $this->termModalOpen = false;
        $this->resetTermForm();
        $this->toast(__('Academic term saved.'));
    }

    public function openCreatePeriod(int $termId): void
    {
        $this->scopedTerm($termId);
        $this->periodTermId = $termId;
        $this->editingPeriodId = null;
        $this->periodLabel = '';
        $this->periodKind = AcademicPeriodKind::Teaching->value;
        $this->periodStartsOn = '';
        $this->periodEndsOn = '';
        $this->periodModalOpen = true;
    }

    public function openEditPeriod(int $periodId): void
    {
        $period = $this->scopedPeriod($periodId);
        $this->periodTermId = $period->academic_term_id;
        $this->editingPeriodId = $period->id;
        $this->periodLabel = $period->label;
        $this->periodKind = $period->kind->value;
        $this->periodStartsOn = $period->starts_on->toDateString();
        $this->periodEndsOn = $period->ends_on->toDateString();
        $this->periodModalOpen = true;
    }

    public function savePeriod(): void
    {
        $data = $this->validate([
            'periodTermId' => ['required', 'integer'],
            'periodLabel' => ['required', 'string', 'max:255'],
            'periodKind' => ['required', Rule::enum(AcademicPeriodKind::class)],
            'periodStartsOn' => ['required', 'date'],
            'periodEndsOn' => ['required', 'date', 'after_or_equal:periodStartsOn'],
        ]);

        $this->scopedTerm((int) $data['periodTermId']);

        if ($this->editingPeriodId) {
            $period = $this->scopedPeriod($this->editingPeriodId);
            $period->update([
                'label' => $data['periodLabel'],
                'kind' => $data['periodKind'],
                'starts_on' => $data['periodStartsOn'],
                'ends_on' => $data['periodEndsOn'],
            ]);
        } else {
            AcademicPeriod::query()->create([
                'academic_term_id' => $data['periodTermId'],
                'label' => $data['periodLabel'],
                'kind' => $data['periodKind'],
                'starts_on' => $data['periodStartsOn'],
                'ends_on' => $data['periodEndsOn'],
            ]);
        }

        $this->periodModalOpen = false;
        $this->toast(__('Period saved.'));
    }

    protected function scopedTerm(int $termId): AcademicTerm
    {
        return AcademicTerm::query()
            ->where('institution_id', $this->institutionId())
            ->findOrFail($termId);
    }

    protected function scopedPeriod(int $periodId): AcademicPeriod
    {
        return AcademicPeriod::query()
            ->whereHas('term', fn ($term) => $term->where('institution_id', $this->institutionId()))
            ->findOrFail($periodId);
    }

    protected function resetTermForm(): void
    {
        $this->editingTermId = null;
        $this->termName = '';
        $this->termStartsOn = '';
        $this->termEndsOn = '';
        $this->termIsActive = true;
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $term = trim($this->search);

        $terms = AcademicTerm::query()
            ->with('periods')
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, fn ($q) => $q->where('institution_id', $institutionId))
            ->when($term !== '', fn ($q) => $q->where('name', 'like', '%'.$term.'%'))
            ->orderByDesc('starts_on')
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.institute.academic.calendar',
            'academic-calendar',
            'Academic setup',
            'Calendar',
            compact('terms'),
            'Career Office',
        );
    }
}
