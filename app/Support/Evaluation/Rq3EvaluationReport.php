<?php

namespace App\Support\Evaluation;

class Rq3EvaluationReport
{
    private int $constraintViolations = 0;

    private int $rankingErrors = 0;

    /** @var list<string> */
    private array $notes = [];

    /**
     * @param  list<string>  $expectedRecommended
     * @param  list<string>  $expectedExcluded
     * @param  list<string>  $actualRecommended
     * @param  list<string>  $actualExcluded
     */
    public function recordStudentScenario(
        string $name,
        array $expectedRecommended,
        array $expectedExcluded,
        array $actualRecommended,
        array $actualExcluded,
    ): void {
        foreach ($actualRecommended as $key) {
            if (in_array($key, $expectedExcluded, true)) {
                $this->constraintViolations++;
                $this->notes[] = $name.': ineligible job recommended ('.$key.')';
            }
        }

        if ($actualRecommended !== $expectedRecommended) {
            $this->rankingErrors++;
            $this->notes[] = $name.': expected ['.implode(', ', $expectedRecommended).'] but ranked ['.implode(', ', $actualRecommended).']';
        }

        foreach ($expectedExcluded as $key) {
            if (! in_array($key, $actualExcluded, true) && ! in_array($key, $actualRecommended, true)) {
                $this->notes[] = $name.': excluded job was not shown ('.$key.')';
            }
        }
    }

    /**
     * @param  list<string>  $expectedRanked
     * @param  list<string>  $expectedIneligible
     * @param  list<string>  $actualRanked
     * @param  list<string>  $actualIneligible
     */
    public function recordEmployerScenario(
        array $expectedRanked,
        array $expectedIneligible,
        array $actualRanked,
        array $actualIneligible,
    ): void {
        foreach ($actualRanked as $email) {
            if (in_array($email, $expectedIneligible, true)) {
                $this->constraintViolations++;
                $this->notes[] = 'employer-view: ineligible applicant ranked ('.$email.')';
            }
        }

        if ($actualRanked !== $expectedRanked) {
            $this->rankingErrors++;
            $this->notes[] = 'employer-view: expected ['.implode(', ', $expectedRanked).'] but ranked ['.implode(', ', $actualRanked).']';
        }

        foreach ($expectedIneligible as $email) {
            if (! in_array($email, $actualIneligible, true)) {
                $this->constraintViolations++;
                $this->notes[] = 'employer-view: ineligible applicant was not separated ('.$email.')';
            }
        }
    }

    public function constraintViolations(): int
    {
        return $this->constraintViolations;
    }

    public function rankingErrors(): int
    {
        return $this->rankingErrors;
    }

    public function summary(): string
    {
        $lines = [
            'Constraint violations: '.$this->constraintViolations,
            'Ranking errors: '.$this->rankingErrors,
        ];

        return implode('. ', array_merge($lines, $this->notes));
    }

    public function publish(?string $path = null): string
    {
        $summary = $this->summary();
        $path ??= storage_path('app/rq3-evaluation-report.txt');

        fwrite(STDOUT, $summary.PHP_EOL);
        file_put_contents($path, $summary.PHP_EOL);

        return $path;
    }
}
