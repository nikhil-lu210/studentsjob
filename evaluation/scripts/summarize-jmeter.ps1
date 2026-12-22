param(
    [Parameter(Mandatory = $true)][string]$CampaignDir
)

$ErrorActionPreference = 'Stop'

function Get-Percentile {
    param([double[]]$Values, [double]$Percentile)
    if ($Values.Count -eq 0) { return $null }
    $sorted = $Values | Sort-Object
    $rank = [math]::Ceiling(($Percentile / 100.0) * $sorted.Count)
    if ($rank -lt 1) { $rank = 1 }
    if ($rank -gt $sorted.Count) { $rank = $sorted.Count }
    return $sorted[$rank - 1]
}

function Get-RunMetrics {
    param([string]$JtlPath)
    $rows = Import-Csv -Path $JtlPath
    $metrics = @()
    $groups = $rows | Group-Object -Property label
    foreach ($group in $groups) {
        $elapsed = @($group.Group | ForEach-Object { [double]$_.elapsed })
        $failed = @($group.Group | Where-Object { $_.success -ne 'true' }).Count
        $count = $group.Count
        $start = ($group.Group | ForEach-Object { [int64]$_.timeStamp } | Measure-Object -Minimum).Minimum
        $end = ($group.Group | ForEach-Object { [int64]$_.timeStamp + [int64]$_.elapsed } | Measure-Object -Maximum).Maximum
        $seconds = [math]::Max((($end - $start) / 1000.0), 0.001)
        $metrics += [pscustomobject]@{
            label = $group.Name
            samples = $count
            mean_ms = [math]::Round((($elapsed | Measure-Object -Average).Average), 3)
            p95_ms = [math]::Round((Get-Percentile -Values $elapsed -Percentile 95), 3)
            throughput_per_second = [math]::Round(($count / $seconds), 4)
            error_rate = [math]::Round(($failed / [math]::Max($count, 1)), 6)
        }
    }
    return $metrics
}

function Get-ResourceAverages {
    param([string]$ResourcesPath)
    if (-not (Test-Path $ResourcesPath)) {
        return $null
    }
    $rows = @(Import-Csv -Path $ResourcesPath)
    if ($rows.Count -eq 0) {
        return $null
    }
    $columns = @(
        'cpu_total_percent',
        'memory_available_mb',
        'memory_used_mb',
        'php_cpu_percent',
        'php_working_set_mb',
        'httpd_cpu_percent',
        'httpd_working_set_mb',
        'mysqld_cpu_percent',
        'mysqld_working_set_mb'
    )
    $averages = [ordered]@{ samples = $rows.Count }
    foreach ($column in $columns) {
        $values = @($rows | ForEach-Object { [double]$_.$column })
        $averages[$column] = if ($values.Count -eq 0) { $null } else { [math]::Round((($values | Measure-Object -Average).Average), 3) }
    }
    return [pscustomobject]$averages
}

function Test-FailedRun {
    param([string]$RunDir)
    $logPath = Join-Path $RunDir 'jmeter.log'
    if (Test-Path $logPath) {
        $crash = Select-String -Path $logPath -Pattern 'StackOverflowError|Uncaught exception' -Quiet
        if ($crash) {
            return $true
        }
    }
    $exitFile = Join-Path $RunDir 'jmeter-exit.txt'
    if (-not (Test-Path $exitFile)) {
        return $false
    }
    $raw = (Get-Content -Path $exitFile -Raw).Trim()
    $code = 0
    if ([int]::TryParse($raw, [ref]$code)) {
        return $code -ne 0
    }
    return $raw -ne '' -and $raw -ne '0'
}

$runRows = @()
$resourceRows = @()
$failedRuns = @()
$runDirs = Get-ChildItem -Path $CampaignDir -Directory | Where-Object { $_.Name -match '^users-\d+-run-\d+$' } | Sort-Object Name
foreach ($runDir in $runDirs) {
    $users = if ($runDir.Name -match '^users-(\d+)-run-(\d+)$') { [int]$Matches[1] } else { 0 }
    $run = if ($runDir.Name -match '^users-(\d+)-run-(\d+)$') { [int]$Matches[2] } else { 0 }

    if (Test-FailedRun -RunDir $runDir.FullName) {
        $exitFile = Join-Path $runDir.FullName 'jmeter-exit.txt'
        $exitCode = if (Test-Path $exitFile) { (Get-Content -Path $exitFile -Raw).Trim() } else { '1' }
        $logPath = Join-Path $runDir.FullName 'jmeter.log'
        $crashed = (Test-Path $logPath) -and (Select-String -Path $logPath -Pattern 'StackOverflowError|Uncaught exception' -Quiet)
        $reason = if ($crashed) {
            'JMeter recorded an uncaught thread error and was excluded from the averages.'
        } else {
            'JMeter exited with a non-zero status and was excluded from the averages.'
        }
        $failedRuns += [pscustomobject]@{
            users = $users
            run = $run
            directory = $runDir.Name
            exit_code = $exitCode
            reason = $reason
        }
        continue
    }

    $jtl = Join-Path $runDir.FullName 'results.jtl'
    if (-not (Test-Path $jtl)) { continue }
    if (-not (Select-String -Path $jtl -Pattern '^timeStamp,' -Quiet)) { continue }

    $metrics = Get-RunMetrics -JtlPath $jtl
    $metrics | Export-Csv -Path (Join-Path $runDir.FullName 'metrics.csv') -NoTypeInformation -Encoding UTF8
    foreach ($metric in $metrics) {
        $runRows += [pscustomobject]@{
            users = $users
            run = $run
            label = $metric.label
            samples = $metric.samples
            mean_ms = $metric.mean_ms
            p95_ms = $metric.p95_ms
            throughput_per_second = $metric.throughput_per_second
            error_rate = $metric.error_rate
        }
    }

    $resourceAverage = Get-ResourceAverages -ResourcesPath (Join-Path $runDir.FullName 'resources.csv')
    if ($resourceAverage -ne $null) {
        $resourceRows += [pscustomobject]@{
            users = $users
            run = $run
            samples = $resourceAverage.samples
            cpu_total_percent = $resourceAverage.cpu_total_percent
            memory_available_mb = $resourceAverage.memory_available_mb
            memory_used_mb = $resourceAverage.memory_used_mb
            php_cpu_percent = $resourceAverage.php_cpu_percent
            php_working_set_mb = $resourceAverage.php_working_set_mb
            httpd_cpu_percent = $resourceAverage.httpd_cpu_percent
            httpd_working_set_mb = $resourceAverage.httpd_working_set_mb
            mysqld_cpu_percent = $resourceAverage.mysqld_cpu_percent
            mysqld_working_set_mb = $resourceAverage.mysqld_working_set_mb
        }
    }
}

$runSummary = Join-Path $CampaignDir 'run-metrics.csv'
$runRows | Export-Csv -Path $runSummary -NoTypeInformation -Encoding UTF8

$resourceSummary = Join-Path $CampaignDir 'run-resources.csv'
$resourceRows | Export-Csv -Path $resourceSummary -NoTypeInformation -Encoding UTF8

$failedPath = Join-Path $CampaignDir 'failed-runs.csv'
if ($failedRuns.Count -eq 0) {
    'users,run,directory,exit_code,reason' | Set-Content -Path $failedPath -Encoding UTF8
} else {
    $failedRuns | Export-Csv -Path $failedPath -NoTypeInformation -Encoding UTF8
}

$averaged = @()
$levelGroups = $runRows | Group-Object users, label
foreach ($group in $levelGroups) {
    $sample = $group.Group | Select-Object -First 1
    $averaged += [pscustomobject]@{
        users = $sample.users
        label = $sample.label
        runs = $group.Count
        mean_ms = [math]::Round((($group.Group | Measure-Object -Property mean_ms -Average).Average), 3)
        p95_ms = [math]::Round((($group.Group | Measure-Object -Property p95_ms -Average).Average), 3)
        throughput_per_second = [math]::Round((($group.Group | Measure-Object -Property throughput_per_second -Average).Average), 4)
        error_rate = [math]::Round((($group.Group | Measure-Object -Property error_rate -Average).Average), 6)
    }
}

$averagePath = Join-Path $CampaignDir 'summary-averaged.csv'
$averaged | Sort-Object users, label | Export-Csv -Path $averagePath -NoTypeInformation -Encoding UTF8

$resourceAveraged = @()
$resourceGroups = $resourceRows | Group-Object users
foreach ($group in $resourceGroups) {
    $sample = $group.Group | Select-Object -First 1
    $resourceAveraged += [pscustomobject]@{
        users = $sample.users
        runs = $group.Count
        cpu_total_percent = [math]::Round((($group.Group | Measure-Object -Property cpu_total_percent -Average).Average), 3)
        memory_available_mb = [math]::Round((($group.Group | Measure-Object -Property memory_available_mb -Average).Average), 3)
        memory_used_mb = [math]::Round((($group.Group | Measure-Object -Property memory_used_mb -Average).Average), 3)
        php_cpu_percent = [math]::Round((($group.Group | Measure-Object -Property php_cpu_percent -Average).Average), 3)
        php_working_set_mb = [math]::Round((($group.Group | Measure-Object -Property php_working_set_mb -Average).Average), 3)
        httpd_cpu_percent = [math]::Round((($group.Group | Measure-Object -Property httpd_cpu_percent -Average).Average), 3)
        httpd_working_set_mb = [math]::Round((($group.Group | Measure-Object -Property httpd_working_set_mb -Average).Average), 3)
        mysqld_cpu_percent = [math]::Round((($group.Group | Measure-Object -Property mysqld_cpu_percent -Average).Average), 3)
        mysqld_working_set_mb = [math]::Round((($group.Group | Measure-Object -Property mysqld_working_set_mb -Average).Average), 3)
    }
}

$resourceAveragePath = Join-Path $CampaignDir 'summary-resources-averaged.csv'
$resourceAveraged | Sort-Object users | Export-Csv -Path $resourceAveragePath -NoTypeInformation -Encoding UTF8

if ($failedRuns.Count -gt 0) {
    Write-Output ('Excluded failed runs: ' + $failedRuns.Count)
    $failedRuns | ForEach-Object { Write-Output ($_.directory + ' exit ' + $_.exit_code) }
} else {
    Write-Output 'Excluded failed runs: 0'
}

Write-Output $averagePath
Write-Output $resourceAveragePath
