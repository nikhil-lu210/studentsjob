<?php

namespace App\Support\Academic;

use App\Models\Program;
use App\Models\ProgramSemesterRoutine;
use Carbon\Carbon;

class ListProgramRoutineWindows
{
    public function __construct(
        protected AcademicSeasonCalendar $calendar = new AcademicSeasonCalendar,
    ) {}

    /**
     * One row per teaching session (Oct–Jan or Feb–May) for the program.
     * Institute uploads a single combined routine for all courses in that session.
     *
     * @return list<array{
     *   starts_on: string,
     *   ends_on: string,
     *   label: string,
     *   season_label: string,
     *   routine: ProgramSemesterRoutine|null,
     *   is_current: bool,
     *   is_expired: bool,
     *   is_upcoming: bool
     * }>
     */
    public function forProgram(Program $program, ?int $aroundYear = null): array
    {
        $aroundYear ??= (int) now()->year;
        $today = now()->toDateString();

        $keyed = [];

        // Nearby calendar years: Winter (Oct Y–Jan Y+1) and Spring (Feb–May Y).
        foreach (range($aroundYear - 1, $aroundYear + 1) as $year) {
            $spring = $this->calendar->febMay($year);
            $keyed[$spring['starts_on'].'|'.$spring['ends_on']] = [
                'starts_on' => $spring['starts_on'],
                'ends_on' => $spring['ends_on'],
                'season_label' => __('Spring session'),
                'label' => __('Spring · :start – :end', [
                    'start' => Carbon::parse($spring['starts_on'])->format('M j, Y'),
                    'end' => Carbon::parse($spring['ends_on'])->format('M j, Y'),
                ]),
            ];

            $winter = $this->calendar->octJan($year);
            $keyed[$winter['starts_on'].'|'.$winter['ends_on']] = [
                'starts_on' => $winter['starts_on'],
                'ends_on' => $winter['ends_on'],
                'season_label' => __('Winter session'),
                'label' => __('Winter · :start – :end', [
                    'start' => Carbon::parse($winter['starts_on'])->format('M j, Y'),
                    'end' => Carbon::parse($winter['ends_on'])->format('M j, Y'),
                ]),
            ];
        }

        $routines = ProgramSemesterRoutine::query()
            ->where('program_id', $program->id)
            ->with('slots')
            ->get()
            ->keyBy(fn (ProgramSemesterRoutine $r) => $r->window_starts_on->toDateString().'|'.$r->window_ends_on->toDateString());

        $rows = [];
        foreach ($keyed as $key => $row) {
            $routine = $routines->get($key);
            $isCurrent = $today >= $row['starts_on'] && $today <= $row['ends_on'];
            $isExpired = $today > $row['ends_on'];

            $rows[] = [
                ...$row,
                'routine' => $routine,
                'is_current' => $isCurrent,
                'is_expired' => $isExpired,
                'is_upcoming' => $today < $row['starts_on'],
            ];
        }

        usort($rows, fn (array $a, array $b): int => $a['starts_on'] <=> $b['starts_on']);

        // Hide far-past sessions unless they already have a routine (for audit).
        return array_values(array_filter($rows, function (array $row) use ($today): bool {
            if ($row['routine'] !== null) {
                return true;
            }

            // Keep current, upcoming, and the previous session for late uploads.
            $cutoff = Carbon::parse($today)->subMonths(5)->toDateString();

            return $row['ends_on'] >= $cutoff;
        }));
    }
}
