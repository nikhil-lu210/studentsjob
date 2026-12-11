<?php

namespace App\Support\Academic;

use App\Enums\IntakeSemesterKind;
use App\Models\Intake;
use App\Models\IntakeSemester;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class IntakeSemesterPlanner
{
    /**
     * @param  Collection<int, IntakeSemester>|iterable<IntakeSemester>  $semesters
     * @param  array{starts_on: string, ends_on: string}|null  $candidate
     * @param  int|null  $ignoreId
     */
    public function assertNoOverlap(iterable $semesters, ?array $candidate = null, ?int $ignoreId = null): void
    {
        $ranges = collect($semesters)
            ->when($ignoreId !== null, fn (Collection $c) => $c->reject(fn (IntakeSemester $s) => $s->id === $ignoreId))
            ->map(fn (IntakeSemester $s) => [
                'id' => $s->id,
                'starts_on' => $s->starts_on->toDateString(),
                'ends_on' => $s->ends_on->toDateString(),
                'label' => $s->label,
            ]);

        if ($candidate !== null) {
            $ranges->push([
                'id' => null,
                'starts_on' => $candidate['starts_on'],
                'ends_on' => $candidate['ends_on'],
                'label' => $candidate['label'] ?? 'New semester',
            ]);
        }

        $list = $ranges->sortBy('starts_on')->values();

        for ($i = 0; $i < $list->count(); $i++) {
            for ($j = $i + 1; $j < $list->count(); $j++) {
                $a = $list[$i];
                $b = $list[$j];

                if ($a['starts_on'] <= $b['ends_on'] && $b['starts_on'] <= $a['ends_on']) {
                    throw ValidationException::withMessages([
                        'periodStartsOn' => [__('Semester dates overlap. Each day can belong to only one semester.')],
                        'starts_on' => [__('Semester dates overlap. Each day can belong to only one semester.')],
                    ]);
                }
            }
        }
    }

    /**
     * @return array{status: string, semester: ?IntakeSemester, kind: ?IntakeSemesterKind, label: ?string}
     */
    public function resolveForDate(Intake $intake, CarbonInterface $date): array
    {
        $day = $date->toDateString();
        $semesters = $intake->relationLoaded('semesters')
            ? $intake->semesters
            : $intake->semesters()->orderBy('starts_on')->get();

        if ($semesters->isEmpty()) {
            return [
                'status' => 'no_plan',
                'semester' => null,
                'kind' => null,
                'label' => null,
            ];
        }

        $first = $semesters->sortBy('starts_on')->first();
        $last = $semesters->sortByDesc('ends_on')->first();

        if ($day < $first->starts_on->toDateString()) {
            return [
                'status' => 'not_started',
                'semester' => null,
                'kind' => null,
                'label' => null,
            ];
        }

        if ($day > $last->ends_on->toDateString()) {
            return [
                'status' => 'finished',
                'semester' => null,
                'kind' => null,
                'label' => null,
            ];
        }

        foreach ($semesters as $semester) {
            if ($day >= $semester->starts_on->toDateString() && $day <= $semester->ends_on->toDateString()) {
                return [
                    'status' => 'semester',
                    'semester' => $semester,
                    'kind' => $semester->kind,
                    'label' => $semester->label,
                ];
            }
        }

        return [
            'status' => 'gap_break',
            'semester' => null,
            'kind' => IntakeSemesterKind::Break,
            'label' => __('Break'),
        ];
    }
}
