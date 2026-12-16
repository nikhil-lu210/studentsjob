<?php

namespace App\Support\Academic;

use App\Models\AcademicSession;
use App\Models\Institution;
use App\Models\InstitutionClassRoutine;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class ResolveCurrentInstitutionSession
{
    public function __construct(
        protected InstitutionSessionCalendar $calendar = new InstitutionSessionCalendar,
    ) {}

    /**
     * @return array{
     *   status: 'teaching'|'break'|'no_sessions',
     *   session: AcademicSession|null,
     *   session_year: int|null,
     *   window: array{starts_on: string, ends_on: string}|null,
     *   routine: InstitutionClassRoutine|null
     * }
     */
    public function forInstitution(Institution $institution, ?CarbonInterface $on = null): array
    {
        $on = Carbon::parse($on ?? now())->startOfDay();

        $sessions = AcademicSession::query()
            ->where('institution_id', $institution->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($sessions->isEmpty()) {
            return [
                'status' => 'no_sessions',
                'session' => null,
                'session_year' => null,
                'window' => null,
                'routine' => null,
            ];
        }

        if ($this->calendar->isBreakDate($institution, $on)) {
            return [
                'status' => 'break',
                'session' => null,
                'session_year' => null,
                'window' => null,
                'routine' => null,
            ];
        }

        $month = (int) $on->month;

        foreach ($sessions->where('is_teaching', true) as $session) {
            if (! $this->calendar->monthInRange($month, $session->start_month, $session->end_month)) {
                continue;
            }

            $sessionYear = $this->calendar->sessionYearForDate($session, $on);
            $window = $this->calendar->windowFor($session, $sessionYear);
            $day = $on->toDateString();

            if ($day < $window['starts_on'] || $day > $window['ends_on']) {
                continue;
            }

            $routine = InstitutionClassRoutine::query()
                ->where('institution_id', $institution->id)
                ->where('academic_session_id', $session->id)
                ->where('session_year', $sessionYear)
                ->with(['slots.degreeType', 'slots.program'])
                ->first();

            return [
                'status' => 'teaching',
                'session' => $session,
                'session_year' => $sessionYear,
                'window' => $window,
                'routine' => $routine,
            ];
        }

        return [
            'status' => 'break',
            'session' => null,
            'session_year' => null,
            'window' => null,
            'routine' => null,
        ];
    }
}
