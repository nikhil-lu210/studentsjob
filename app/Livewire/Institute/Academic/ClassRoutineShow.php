<?php

namespace App\Livewire\Institute\Academic;

use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\InstitutionClassRoutine;
use Carbon\Carbon;
use Livewire\Component;

class ClassRoutineShow extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    public int $routineId;

    /** @var string 'all'|Mon|Tue|... */
    public string $focusDay = 'all';

    public function mount(InstitutionClassRoutine|int $routine): void
    {
        $this->routineId = $routine instanceof InstitutionClassRoutine
            ? (int) $routine->id
            : (int) $routine;

        $this->scopedRoutine();
    }

    public function setFocusDay(string $day): void
    {
        $allowed = ['all', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        if (! in_array($day, $allowed, true)) {
            return;
        }

        $this->focusDay = $day;
    }

    public function deleteRoutine(): void
    {
        $this->scopedRoutine()->delete();

        $this->redirect(route('institute.academic.class-routine'), navigate: true);
    }

    public function render()
    {
        $routine = $this->scopedRoutine();

        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $slotsByDay = collect($days)->mapWithKeys(fn (string $day) => [$day => collect()]);

        foreach ($routine->slots as $slot) {
            if (! $slotsByDay->has($slot->day)) {
                continue;
            }
            $slotsByDay[$slot->day] = $slotsByDay[$slot->day]->push($slot);
        }

        $slotsByDay = $slotsByDay->map(
            fn ($slots) => $slots->sortBy(fn ($s) => (string) $s->start_time)->values()
        );

        $counts = $slotsByDay->map->count();
        $visibleDays = $this->focusDay === 'all' ? $days : [$this->focusDay];

        $windowLabel = Carbon::parse($routine->window_starts_on)->format('M j, Y')
            .' – '
            .Carbon::parse($routine->window_ends_on)->format('M j, Y');

        return $this->portalView(
            'livewire.institute.academic.class-routine-show',
            'academic-class-routine',
            'Academic setup',
            'Class Routine',
            [
                'routine' => $routine,
                'days' => $days,
                'visibleDays' => $visibleDays,
                'slotsByDay' => $slotsByDay,
                'counts' => $counts,
                'totalSlots' => $counts->sum(),
                'windowLabel' => $windowLabel,
            ],
            'Career Office',
        );
    }

    protected function scopedRoutine(): InstitutionClassRoutine
    {
        return InstitutionClassRoutine::query()
            ->where('institution_id', $this->institutionId())
            ->with(['academicSession', 'slots.degreeType', 'slots.program'])
            ->whereKey($this->routineId)
            ->firstOrFail();
    }
}
