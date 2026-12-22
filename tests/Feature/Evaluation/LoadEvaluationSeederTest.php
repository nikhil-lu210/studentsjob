<?php

namespace Tests\Feature\Evaluation;

use App\Enums\Role;
use App\Models\Employer;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LoadEvaluationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class LoadEvaluationSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_load_seeder_creates_synthetic_accounts_and_a_unique_login_file(): void
    {
        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Employer->value);
        RoleModel::findOrCreate(Role::Institute->value);

        $csv = storage_path('framework/testing/load-accounts.csv');
        File::ensureDirectoryExists(dirname($csv));
        File::delete($csv);
        config(['evaluation.load_accounts_csv' => $csv]);

        $this->seed(LoadEvaluationSeeder::class);

        $this->assertGreaterThanOrEqual(200, User::role(Role::Student->value)->where('email', 'like', 'load.student%@load.studentsjob.test')->count());
        $this->assertGreaterThanOrEqual(20, Employer::query()->where('company_name', 'like', 'Load Employer %')->count());
        $this->assertGreaterThanOrEqual(100, JobListing::query()->where('scenario_key', 'like', 'load-job-%')->count());
        $this->assertGreaterThan(0, JobApplication::query()->where('note', 'Synthetic load-test application.')->count());
        $this->assertSame(0, User::query()->where('email', 'like', '%@nup.ac.cy')->where('email', 'like', 'load.%')->count());
        $this->assertFalse(User::query()->where('email', 'n.kurmi@nup.ac.cy')->exists());

        $this->assertFileExists($csv);
        $rows = array_map('str_getcsv', file($csv) ?: []);
        $this->assertSame(['email', 'password', 'role', 'job_hash'], $rows[0]);

        $accounts = array_slice($rows, 1);
        $emails = array_column($accounts, 0);
        $this->assertSame($emails, array_values(array_unique($emails)));
        $this->assertGreaterThanOrEqual(220, count($accounts));

        $firstHundred = array_slice($accounts, 0, 100);
        $roles = array_unique(array_column($firstHundred, 2));
        $this->assertContains('student', $roles);
        $this->assertContains('employer', $roles);

        foreach ($accounts as $account) {
            $this->assertContains($account[2], ['student', 'employer']);
            $this->assertNotSame('', $account[0]);
            $this->assertNotSame('', $account[1]);
            if ($account[2] === 'employer') {
                $this->assertNotSame('', $account[3]);
            }
        }
    }

    public function test_ordinary_database_seeder_does_not_load_the_performance_set(): void
    {
        $this->assertStringNotContainsString('LoadEvaluationSeeder', (string) file_get_contents(base_path('database/seeders/DatabaseSeeder.php')));
        $this->assertTrue(class_exists(DatabaseSeeder::class));
    }

    public function test_jmeter_plan_and_evaluation_scripts_are_present_without_recorded_results(): void
    {
        $plan = (string) file_get_contents(base_path('evaluation/jmeter/studentsjob-load.jmx'));

        foreach (['login-page', 'login-submit', 'student-jobs', 'student-recommendations', 'employer-applicants'] as $label) {
            $this->assertStringContainsString($label, $plan);
        }

        $this->assertStringContainsString('${__P(threads,10)}', $plan);
        $this->assertStringContainsString('${__P(ramp,30)}', $plan);
        $this->assertStringContainsString('${__P(duration,180)}', $plan);
        $this->assertStringContainsString('Pin account for this thread', $plan);
        $this->assertStringContainsString('account_pinned', $plan);
        $this->assertStringContainsString('${__jexl3(&quot;${pinned_role}&quot;==&quot;student&quot;)}', $plan);
        $this->assertStringContainsString('${__jexl3(&quot;${pinned_role}&quot;==&quot;employer&quot;)}', $plan);
        $this->assertStringContainsString('/employer/jobs/${pinned_job_hash}', $plan);
        $this->assertStringContainsString('Student Portal|Employer Portal', $plan);
        $this->assertStringNotContainsString('>Portal</stringProp>', $plan);
        $this->assertStringNotContainsString('Repeat signed-in pages', $plan);
        $this->assertStringNotContainsString('LoopController.continue_forever">true', $plan);
        $this->assertFileExists(base_path('evaluation/scripts/run-jmeter.ps1'));
        $this->assertFileExists(base_path('evaluation/scripts/run-phpunit.ps1'));
        $this->assertFileExists(base_path('evaluation/scripts/record-environment.ps1'));
        $this->assertFileExists(base_path('evaluation/scripts/summarize-jmeter.ps1'));
        $this->assertFileExists(base_path('evaluation/scripts/sample-resources.ps1'));

        $runner = (string) file_get_contents(base_path('evaluation/scripts/run-jmeter.ps1'));
        $this->assertStringContainsString('10, 25, 50, 100', $runner);
        $this->assertStringContainsString('$runsPerLevel = 3', $runner);
        $this->assertStringContainsString('-n', $runner);
        $this->assertStringContainsString('"{0}"', $runner);
        $this->assertStringContainsString('-j', $runner);
        $this->assertStringContainsString('StackOverflowError|Uncaught exception', $runner);
        $this->assertStringContainsString('evaluation\\output\\jmeter', $runner);
        $this->assertDoesNotMatchRegularExpression('/mean_ms\s*=\s*\d+/', $runner);

        $summary = (string) file_get_contents(base_path('evaluation/scripts/summarize-jmeter.ps1'));
        $this->assertStringContainsString('resources.csv', $summary);
        $this->assertStringContainsString('jmeter-exit.txt', $summary);
        $this->assertStringContainsString('failed-runs.csv', $summary);
        $this->assertStringContainsString('StackOverflowError|Uncaught exception', $summary);

        $phpunit = (string) file_get_contents(base_path('evaluation/scripts/run-phpunit.ps1'));
        $this->assertStringContainsString('$ErrorActionPreference = \'Continue\'', $phpunit);
    }
}
