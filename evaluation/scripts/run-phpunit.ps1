# Runs the PHPUnit suite and writes JUnit XML. Raw output is kept.

$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path
$stamp = Get-Date -Format 'yyyyMMdd-HHmmss'
$outDir = Join-Path $root "evaluation\output\phpunit\$stamp"
New-Item -ItemType Directory -Force -Path $outDir | Out-Null

$junit = Join-Path $outDir 'junit.xml'
$log = Join-Path $outDir 'phpunit.log'

Push-Location $root
try {
    & php artisan test --log-junit $junit *>&1 | Tee-Object -FilePath $log
    $code = $LASTEXITCODE
} finally {
    Pop-Location
}

Write-Output $outDir
exit $code
