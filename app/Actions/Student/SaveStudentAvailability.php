<?php

namespace App\Actions\Student;

use App\Models\StudentAvailabilityPeriod;
use App\Models\StudentProfile;
use App\Support\Compliance\ComplianceChecker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaveStudentAvailability
{
    public const MAX_PERIODS = 40;

    public function __construct(
        protected ComplianceChecker $checker,
    ) {}

    /**
     * @param  list<array{day: string, starts_at: string, ends_at: string}>  $periods
     */
    public function handle(StudentProfile $profile, array $periods): void
    {
        $clean = $this->validated($periods);

        DB::transaction(function () use ($profile, $clean): void {
            $profile->availabilityPeriods()->delete();

            foreach ($clean as $period) {
                StudentAvailabilityPeriod::query()->create([
                    'student_profile_id' => $profile->id,
                    ...$period,
                ]);
            }
        });
    }

    /**
     * @param  list<array{day?: string, starts_at?: string, ends_at?: string}>  $periods
     * @return list<array{day: string, starts_at: string, ends_at: string}>
     */
    public function validated(array $periods): array
    {
        $validator = Validator::make(
            ['periods' => $periods],
            [
                'periods' => ['array', 'max:'.self::MAX_PERIODS],
                'periods.*.day' => ['required', 'string', Rule::in(ComplianceChecker::WEEKDAYS)],
                'periods.*.starts_at' => ['required', 'date_format:H:i'],
                'periods.*.ends_at' => ['required', 'date_format:H:i', 'after:periods.*.starts_at'],
            ],
            [
                'periods.max' => __('You can save at most :max availability periods.', ['max' => self::MAX_PERIODS]),
                'periods.*.ends_at.after' => __('Each availability period must end after it starts.'),
            ],
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $clean = [];

        foreach ($periods as $period) {
            $clean[] = [
                'day' => $period['day'],
                'starts_at' => $this->checker->normalizeTime((string) $period['starts_at']),
                'ends_at' => $this->checker->normalizeTime((string) $period['ends_at']),
            ];
        }

        $this->assertNoConflicts($clean);

        return $clean;
    }

    /**
     * @param  list<array{day: string, starts_at: string, ends_at: string}>  $periods
     */
    protected function assertNoConflicts(array $periods): void
    {
        $byDay = [];

        foreach ($periods as $index => $period) {
            $byDay[$period['day']][] = ['index' => $index, ...$period];
        }

        foreach ($byDay as $dayPeriods) {
            $count = count($dayPeriods);

            for ($i = 0; $i < $count; $i++) {
                for ($j = $i + 1; $j < $count; $j++) {
                    $left = $dayPeriods[$i];
                    $right = $dayPeriods[$j];

                    if (! $this->checker->timesOverlap($left['starts_at'], $left['ends_at'], $right['starts_at'], $right['ends_at'])) {
                        continue;
                    }

                    $label = ComplianceChecker::WEEKDAY_LABELS[$left['day']];

                    throw ValidationException::withMessages([
                        'periods.'.$right['index'].'.starts_at' => __(':day periods :firstStart–:firstEnd and :secondStart–:secondEnd overlap.', [
                            'day' => $label,
                            'firstStart' => $left['starts_at'],
                            'firstEnd' => $left['ends_at'],
                            'secondStart' => $right['starts_at'],
                            'secondEnd' => $right['ends_at'],
                        ]),
                    ]);
                }
            }
        }
    }
}
