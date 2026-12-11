<?php

namespace App\Livewire\Institute\Academic;

use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Institution;
use App\Support\Academic\ResolveCurrentInstitutionSession;
use Livewire\Component;

class Calendar extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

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

        return $this->portalView(
            'livewire.institute.academic.calendar',
            'academic-calendar',
            'Academic setup',
            'Academic calendar',
            [
                'current' => $current,
                'days' => $days,
                'slotsByDay' => $slotsByDay,
            ],
            'Career Office',
        );
    }
}
