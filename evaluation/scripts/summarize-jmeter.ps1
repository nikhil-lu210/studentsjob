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

$runRows = @()
$runDirs = Get-ChildItem -Path $CampaignDir -Directory | Where-Object { $_.Name -match '^users-\d+-run-\d+$' } | Sort-Object Name
foreach ($runDir in $runDirs) {
    $jtl = Join-Path $runDir.FullName 'results.jtl'
    if (-not (Test-Path $jtl)) { continue }
    if (-not (Select-String -Path $jtl -Pattern '^timeStamp,' -Quiet)) { continue }
    $users = if ($runDir.Name -match '^users-(\d+)-run-(\d+)$') { [int]$Matches[1] } else { 0 }
    $run = if ($runDir.Name -match '^users-(\d+)-run-(\d+)$') { [int]$Matches[2] } else { 0 }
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
}

$runSummary = Join-Path $CampaignDir 'run-metrics.csv'
$runRows | Export-Csv -Path $runSummary -NoTypeInformation -Encoding UTF8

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
Write-Output $averagePath
