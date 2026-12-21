param(
    [Parameter(Mandatory = $true)][string]$OutFile,
    [Parameter(Mandatory = $true)][string]$StopFile,
    [int]$IntervalSeconds = 2
)

$ErrorActionPreference = 'SilentlyContinue'
New-Item -ItemType Directory -Force -Path (Split-Path $OutFile) | Out-Null
'recorded_at,cpu_total_percent,memory_available_mb,memory_used_mb,php_cpu_percent,php_working_set_mb,httpd_cpu_percent,httpd_working_set_mb,mysqld_cpu_percent,mysqld_working_set_mb' |
    Set-Content -Path $OutFile -Encoding UTF8

function Get-ProcessGroup {
    param([string[]]$Names)
    $cpu = 0.0
    $ws = 0.0
    foreach ($name in $Names) {
        $rows = Get-CimInstance Win32_PerfFormattedData_PerfProc_Process -Filter "Name='$name' OR Name LIKE '$name#%'"
        foreach ($row in $rows) {
            if ($row.Name -eq '_Total' -or $row.Name -eq 'Idle') { continue }
            $cpu += [double]$row.PercentProcessorTime
            $ws += [double]$row.WorkingSetPrivate / 1MB
        }
    }
    return @{ Cpu = [math]::Round($cpu, 2); WorkingSetMb = [math]::Round($ws, 2) }
}

while (-not (Test-Path $StopFile)) {
    $os = Get-CimInstance Win32_OperatingSystem
    $cpu = Get-CimInstance Win32_PerfFormattedData_PerfOS_Processor -Filter "Name='_Total'"
    $php = Get-ProcessGroup @('php', 'php-cgi', 'php-win')
    $httpd = Get-ProcessGroup @('httpd')
    $mysql = Get-ProcessGroup @('mysqld')
    $availableMb = [math]::Round(([double]$os.FreePhysicalMemory) / 1024, 2)
    $usedMb = [math]::Round((([double]$os.TotalVisibleMemorySize - [double]$os.FreePhysicalMemory) / 1024), 2)
    $line = @(
        (Get-Date).ToString('o'),
        [math]::Round([double]$cpu.PercentProcessorTime, 2),
        $availableMb,
        $usedMb,
        $php.Cpu,
        $php.WorkingSetMb,
        $httpd.Cpu,
        $httpd.WorkingSetMb,
        $mysql.Cpu,
        $mysql.WorkingSetMb
    ) -join ','
    Add-Content -Path $OutFile -Value $line -Encoding UTF8
    Start-Sleep -Seconds $IntervalSeconds
}
