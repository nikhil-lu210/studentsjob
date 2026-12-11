<?php

namespace App\Livewire\Institute\Academic;

use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Institution;
use App\Support\Academic\ResolveCurrentInstitutionSession;
use Carbon\Carbon;
use Livewire\Component;

class Calendar extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    /** @var string 'all'|Mon|Tue|... */
    public string $focusDay = 'all';

    public function setFocusDay(string $day): void
    {
        $allowed = ['all', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        if (! in_array($day, $allowed, true)) {
            return;
        }

        $this->focusDay = $day;
    }

    public function render(ResolveCurrentInstitutionSession $resolver)
    {
        $institution = Institution::query()->find($this->institutionId());

        $current = $institution
            ? $resolver->forInstitution($institution)
            : [
                'status' => 'no_sessions',
                'session' => null,
                'session_year' => null,
                'window' => null,
                'routine' => null,
            ];

        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $todayKey = Carbon::now()->format('D'); // Mon, Tue, ...
        if (! in_array($todayKey, $days, true)) {
            $todayKey = 'Mon';
        }

        $slotsByDay = collect($days)->mapWithKeys(fn (string $day) => [$day => collect()]);

        if ($current['routine']) {
            foreach ($current['routine']->slots as $slot) {
                $day = $slot->day;
                if (! $slotsByDay->has($day)) {
                    continue;
                }
                $slotsByDay[$day] = $slotsByDay[$day]->push($slot);
            }

            $slotsByDay = $slotsByDay->map(
                fn ($slots) => $slots->sortBy(fn ($s) => (string) $s->start_time)->values()
            );
        }

        $counts = $slotsByDay->map->count();
        $visibleDays = $this->focusDay === 'all'
            ? $days
            : [$this->focusDay];

        $windowLabel = null;
        if ($current['window']) {
            $windowLabel = Carbon::parse($current['window']['starts_on'])->format('M j, Y')
                .' – '
                .Carbon::parse($current['window']['ends_on'])->format('M j, Y');
        }

        return $this->portalView(
            'livewire.institute.academic.calendar',
            'academic-calendar',
            'Academic setup',
            'Academic calendar',
            [
                'current' => $current,
                'days' => $days,
                'visibleDays' => $visibleDays,
                'slotsByDay' => $slotsByDay,
                'counts' => $counts,
                'todayKey' => $todayKey,
                'windowLabel' => $windowLabel,
                'totalSlots' => $counts->sum(),
            ],
            'Career Office',
        );
    }
}
