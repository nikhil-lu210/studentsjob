# Runs the StudentsJob JMeter plan in non-GUI mode.
# Levels: 10, 25, 50 and 100 users. Three runs each. Raw outputs are kept.

$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path
$plan = Join-Path $root 'evaluation\jmeter\studentsjob-load.jmx'
$props = Join-Path $root 'evaluation\jmeter\csv-results.properties'
$accounts = Join-Path $root 'evaluation\jmeter\data\accounts.csv'
$baseUrl = if ($env:LOAD_BASE_URL) { $env:LOAD_BASE_URL } else { 'http://studentsjob.test' }
$uri = [Uri]$baseUrl
$protocol = $uri.Scheme
$hostName = $uri.Host
$port = if ($uri.IsDefaultPort) { if ($protocol -eq 'https') { 443 } else { 80 } } else { $uri.Port }
$levels = @(10, 25, 50, 100)
$runsPerLevel = 3
$ramp = 30
$duration = 180

function Resolve-JMeter {
    if ($env:JMETER_HOME) {
        $bat = Join-Path $env:JMETER_HOME 'bin\jmeter.bat'
        $bin = Join-Path $env:JMETER_HOME 'bin\jmeter'
        if (Test-Path $bat) { return $bat }
        if (Test-Path $bin) { return $bin }
    }
    $cmd = Get-Command jmeter.bat, jmeter -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($cmd) { return $cmd.Source }
    throw 'JMeter was not found. Install Apache JMeter and set JMETER_HOME to its folder.'
}

if (-not (Test-Path $accounts)) {
    throw 'Missing evaluation\jmeter\data\accounts.csv. Seed LoadEvaluationSeeder on the evaluation database first.'
}

$jmeter = Resolve-JMeter
$stamp = Get-Date -Format 'yyyyMMdd-HHmmss'
$campaign = Join-Path $root "evaluation\output\jmeter\$stamp"
New-Item -ItemType Directory -Force -Path $campaign | Out-Null

& (Join-Path $PSScriptRoot 'record-environment.ps1') | Out-Null

foreach ($users in $levels) {
    for ($run = 1; $run -le $runsPerLevel; $run++) {
        $runDir = Join-Path $campaign ("users-{0}-run-{1}" -f $users, $run)
        New-Item -ItemType Directory -Force -Path $runDir | Out-Null
        $jtl = Join-Path $runDir 'results.jtl'
        $log = Join-Path $runDir 'jmeter.log'
        $html = Join-Path $runDir 'html'
        $resources = Join-Path $runDir 'resources.csv'
        $stopFile = Join-Path $runDir 'resources.stop'

        $samplerScript = Join-Path $PSScriptRoot 'sample-resources.ps1'
        $sampler = Start-Process -FilePath 'powershell.exe' -ArgumentList @(
            '-NoProfile',
            '-ExecutionPolicy', 'Bypass',
            '-File', ('"{0}"' -f $samplerScript),
            '-OutFile', ('"{0}"' -f $resources),
            '-StopFile', ('"{0}"' -f $stopFile)
        ) -PassThru -WindowStyle Hidden

        $jmeterArgs = @(
            '-n',
            '-t', $plan,
            '-l', $jtl,
            '-j', $log,
            '-q', $props,
            '-e',
            '-o', $html,
            "-Jthreads=$users",
            "-Jramp=$ramp",
            "-Jduration=$duration",
            "-Jprotocol=$protocol",
            "-Jhost=$hostName",
            "-Jport=$port",
            ("-Jaccounts=" + ($accounts -replace '\\', '/'))
        )

        try {
            & $jmeter @jmeterArgs
            if ($LASTEXITCODE -ne 0) {
                Set-Content -Path (Join-Path $runDir 'jmeter-exit.txt') -Value $LASTEXITCODE
            }
        } finally {
            New-Item -ItemType File -Force -Path $stopFile | Out-Null
            if ($sampler -and -not $sampler.HasExited) {
                Wait-Process -Id $sampler.Id -Timeout 15 -ErrorAction SilentlyContinue
                if (-not $sampler.HasExited) {
                    Stop-Process -Id $sampler.Id -Force -ErrorAction SilentlyContinue
                }
            }
        }
    }
}

& (Join-Path $PSScriptRoot 'summarize-jmeter.ps1') -CampaignDir $campaign
Write-Output $campaign
