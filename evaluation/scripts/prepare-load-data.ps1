# Seeds the synthetic load set on the current database and writes the account CSV.
# Do not run this against a production database.

$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path
Push-Location $root
try {
    php artisan db:seed --class=LoadEvaluationSeeder
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
} finally {
    Pop-Location
}
