<?php

namespace App\Livewire\Student;

use App\Actions\Student\SaveStudentAvailability;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Support\Academic\SuggestAvailabilityFromRoutine;
use App\Support\Compliance\ComplianceChecker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Availability extends Component
{
    use InteractsWithPortal;

    /** @var list<array{day: string, starts_at: string, ends_at: string}> */
    public array $periods = [];

    /** @var list<array{day: string, starts_at: string, ends_at: string}> */
    public array $suggested = [];

    public bool $suggestionOpen = false;

    public ?string $suggestionReason = null;

    public function mount(): void
    {
        $profile = Auth::user()?->studentProfile;

        if ($profile === null) {
            return;
        }

        $order = array_flip(ComplianceChecker::WEEKDAYS);

        $this->periods = $profile->availabilityPeriods()
            ->get()
            ->sortBy(fn ($period): string => sprintf('%d-%s', $order[$period->day] ?? 99, $period->starts_at))
            ->map(fn ($period): array => [
                'day' => $period->day,
                'starts_at' => $period->starts_at,
                'ends_at' => $period->ends_at,
            ])
            ->values()
            ->all();
    }

    public function addPeriod(): void
    {
        if (count($this->periods) >= SaveStudentAvailability::MAX_PERIODS) {
            $this->addError('periods', __('You can save at most :max availability periods.', ['max' => SaveStudentAvailability::MAX_PERIODS]));

            return;
        }

        $this->periods[] = [
            'day' => 'mon',
            'starts_at' => '09:00',
            'ends_at' => '12:00',
        ];
    }

    public function removePeriod(int $index): void
    {
        unset($this->periods[$index]);
        $this->periods = array_values($this->periods);
    }

    public function removeSuggested(int $index): void
    {
        unset($this->suggested[$index]);
        $this->suggested = array_values($this->suggested);
    }

    public function save(SaveStudentAvailability $save): void
    {
        $profile = Auth::user()?->studentProfile;

        if ($profile === null) {
            $this->addError('periods', __('Complete your student profile first.'));

            return;
        }

        try {
            $save->handle($profile, $this->periods);
        } catch (ValidationException $exception) {
            throw $exception;
        }

        $this->suggestionOpen = false;
        $this->suggested = [];
        $this->toast(__('Availability saved.'));
    }

    public function suggest(SuggestAvailabilityFromRoutine $suggest): void
    {
        $profile = Auth::user()?->studentProfile;

        if ($profile === null) {
            $this->addError('periods', __('Complete your student profile first.'));

            return;
        }

        $result = $suggest->forProfile($profile);
        $this->suggestionReason = $result['reason'];
        $this->suggested = $result['periods'];
        $this->suggestionOpen = $result['available'];

        if (! $result['available']) {
            $this->addError('suggestion', (string) $result['reason']);
        }
    }

    public function confirmSuggestion(SaveStudentAvailability $save): void
    {
        $profile = Auth::user()?->studentProfile;

        if ($profile === null || ! $this->suggestionOpen) {
            $this->addError('suggestion', __('Suggest free periods before confirming them.'));

            return;
        }

        $save->handle($profile, $this->suggested);
        $this->periods = $this->suggested;
        $this->suggestionOpen = false;
        $this->suggested = [];
        $this->suggestionReason = null;
        $this->toast(__('Suggested availability saved.'));
    }

    public function render()
    {
        return $this->portalView(
            'livewire.student.availability',
            'availability',
            'Schedule',
            'Work availability',
            [
                'weekdays' => ComplianceChecker::WEEKDAYS,
                'weekdayLabels' => ComplianceChecker::WEEKDAY_LABELS,
                'maxPeriods' => SaveStudentAvailability::MAX_PERIODS,
                'dayStart' => config('academic_routines.free_window_day_start'),
                'dayEnd' => config('academic_routines.free_window_day_end'),
            ],
            'Student Portal',
        );
    }
}
