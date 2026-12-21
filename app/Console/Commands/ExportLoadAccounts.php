<?php

namespace App\Console\Commands;

use App\Support\Evaluation\LoadAccountExporter;
use Illuminate\Console\Command;

class ExportLoadAccounts extends Command
{
    protected $signature = 'evaluation:export-load-accounts {--path= : Absolute path for the CSV file}';

    protected $description = 'Export synthetic load-test accounts so each virtual user can sign in separately';

    public function handle(LoadAccountExporter $exporter): int
    {
        $path = $exporter->export($this->option('path') ?: null);

        $this->info('Wrote '.$path);

        return self::SUCCESS;
    }
}
