# Runs the PHPUnit suite and writes JUnit XML. Raw output is kept.
# PowerShell 5.1 treats native stderr as an error when ErrorActionPreference is Stop,
# so PHP warnings must not abort this script.

$ErrorActionPreference = 'Continue'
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
