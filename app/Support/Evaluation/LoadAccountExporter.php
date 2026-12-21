<?php

namespace App\Support\Evaluation;

use App\Enums\Role;
use App\Models\Employer;
use App\Models\JobListing;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use Database\Seeders\LoadEvaluationSeeder;
use Illuminate\Support\Facades\File;
use RuntimeException;

class LoadAccountExporter
{
    public function __construct(
        protected JobIdEncoder $encoder,
    ) {}

    public function export(?string $path = null): string
    {
        $path ??= (string) config('evaluation.load_accounts_csv');

        $students = User::query()
            ->role(Role::Student->value)
            ->where('email', 'like', 'load.student%@'.LoadEvaluationSeeder::DOMAIN)
            ->orderBy('email')
            ->get(['id', 'email']);

        $employers = Employer::query()
            ->where('company_name', 'like', 'Load Employer %')
            ->with('user')
            ->orderBy('company_name')
            ->get();

        if ($students->count() < LoadEvaluationSeeder::STUDENT_COUNT) {
            throw new RuntimeException('Load evaluation students are missing. Seed LoadEvaluationSeeder first.');
        }

        if ($employers->count() < LoadEvaluationSeeder::EMPLOYER_COUNT) {
            throw new RuntimeException('Load evaluation employers are missing. Seed LoadEvaluationSeeder first.');
        }

        $studentRows = $students->map(fn (User $user): array => [
            'email' => $user->email,
            'password' => LoadEvaluationSeeder::PASSWORD,
            'role' => 'student',
            'job_hash' => '',
        ])->values()->all();

        $employerRows = $employers->map(function (Employer $employer): array {
            $listing = JobListing::query()
                ->where('employer_id', $employer->id)
                ->where('scenario_key', 'like', 'load-job-%')
                ->orderBy('scenario_key')
                ->first();

            if ($listing === null || $employer->user === null) {
                throw new RuntimeException('Each load employer needs a synthetic vacancy before accounts can be exported.');
            }

            return [
                'email' => $employer->user->email,
                'password' => LoadEvaluationSeeder::PASSWORD,
                'role' => 'employer',
                'job_hash' => $this->encoder->encode($listing->id),
            ];
        })->values()->all();

        $rows = $this->interleave($studentRows, $employerRows);

        File::ensureDirectoryExists(dirname($path));

        $handle = fopen($path, 'w');

        if ($handle === false) {
            throw new RuntimeException('Unable to write the load-test account file.');
        }

        fputcsv($handle, ['email', 'password', 'role', 'job_hash']);

        foreach ($rows as $row) {
            fputcsv($handle, [$row['email'], $row['password'], $row['role'], $row['job_hash']]);
        }

        fclose($handle);

        return $path;
    }

    /**
     * Four students then one employer, repeated, so the first 100 rows
     * contain both roles for a 100-user run.
     *
     * @param  list<array{email: string, password: string, role: string, job_hash: string}>  $students
     * @param  list<array{email: string, password: string, role: string, job_hash: string}>  $employers
     * @return list<array{email: string, password: string, role: string, job_hash: string}>
     */
    protected function interleave(array $students, array $employers): array
    {
        $rows = [];
        $studentIndex = 0;
        $employerIndex = 0;

        while ($studentIndex < count($students) || $employerIndex < count($employers)) {
            for ($i = 0; $i < 4 && $studentIndex < count($students); $i++) {
                $rows[] = $students[$studentIndex];
                $studentIndex++;
            }

            if ($employerIndex < count($employers)) {
                $rows[] = $employers[$employerIndex];
                $employerIndex++;
            }
        }

        return $rows;
    }
}
