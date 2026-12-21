<?php

namespace App\Livewire\Student;

use App\Actions\Student\SaveStudentTimetable;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\AcademicTerm;
use App\Support\BusinessClock;
use App\Support\Compliance\ComplianceChecker;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Schedule extends Component
{
    use InteractsWithPortal;

    public ?int $academic_term_id = null;

    public int $outside_hours_per_week = 0;

    /** @var list<array{day: string, starts_at: string, ends_at: string, label: string}> */
    public array $classSlots = [];

    public function mount(): void
    {
        $profile = Auth::user()?->studentProfile;

        $today = BusinessClock::todayDateString();
        $terms = $this->availableTerms();
        $current = $terms->first(function (AcademicTerm $term) use ($today): bool {
            return $term->starts_on->toDateString() <= $today
                && $term->ends_on->toDateString() >= $today;
        }) ?? $terms->first();

        $this->academic_term_id = $current?->id;

        if ($profile !== null && $this->academic_term_id !== null) {
            $timetable = $profile->timetables()
                ->with('classSlots')
                ->where('academic_term_id', $this->academic_term_id)
                ->first();

            if ($timetable !== null) {
                $this->outside_hours_per_week = (int) $timetable->outside_hours_per_week;
                $this->classSlots = $timetable->classSlots->map(fn ($slot): array => [
                    'day' => $slot->day,
                    'starts_at' => $slot->starts_at,
                    'ends_at' => $slot->ends_at,
                    'label' => (string) ($slot->label ?? ''),
                ])->values()->all();
            }
        }

        if ($this->classSlots === []) {
            $this->addSlot();
        }
    }

    public function addSlot(): void
    {
        if (count($this->classSlots) >= SaveStudentTimetable::MAX_SLOTS) {
            $this->addError('classSlots', __('You can save at most :max class blocks.', ['max' => SaveStudentTimetable::MAX_SLOTS]));

            return;
        }

        $this->classSlots[] = [
            'day' => 'mon',
            'starts_at' => '09:00',
            'ends_at' => '11:00',
            'label' => '',
        ];
    }

    public function removeSlot(int $index): void
    {
        unset($this->classSlots[$index]);
        $this->classSlots = array_values($this->classSlots);
    }

    public function save(SaveStudentTimetable $save): void
    {
        $profile = Auth::user()?->studentProfile;

        if ($profile === null) {
            $this->addError('academic_term_id', __('Complete your student profile first.'));

            return;
        }

        $save->handle($profile, [
            'academic_term_id' => $this->academic_term_id,
            'outside_hours_per_week' => $this->outside_hours_per_week,
        ], $this->classSlots);

        $this->toast(__('Timetable saved for this term.'));
    }

    public function render()
    {
        $profile = Auth::user()?->studentProfile;

        return $this->portalView(
            'livewire.student.schedule',
            'schedule',
            'Schedule',
            'Weekly class timetable',
            [
                'terms' => $this->availableTerms(),
                'weekdays' => ComplianceChecker::WEEKDAYS,
                'weekdayLabels' => ComplianceChecker::WEEKDAY_LABELS,
                'isFirstSemester' => (bool) $profile?->is_first_semester,
                'hasInstitution' => $profile?->institution_id !== null,
                'maxSlots' => SaveStudentTimetable::MAX_SLOTS,
            ],
            'Student Portal',
        );
    }

    /**
     * @return Collection<int, AcademicTerm>
     */
    protected function availableTerms()
    {
        $profile = Auth::user()?->studentProfile;

        if ($profile?->institution_id === null) {
            return collect();
        }

        return AcademicTerm::query()
            ->where('is_active', true)
            ->where('institution_id', $profile->institution_id)
            ->orderByDesc('starts_on')
            ->get();
    }
}
