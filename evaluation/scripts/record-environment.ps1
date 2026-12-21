# Records the machine and software used for a frozen evaluation commit.
# Does not record measured response times or resource samples.

$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path
$stamp = Get-Date -Format 'yyyyMMdd-HHmmss'
$outDir = Join-Path $root 'evaluation\output\environment'
New-Item -ItemType Directory -Force -Path $outDir | Out-Null
$outFile = Join-Path $outDir "environment-$stamp.txt"

function Invoke-Captured {
    param([string]$Label, [scriptblock]$Block)
    $lines = @("[$Label]")
    $previous = $ErrorActionPreference
    $ErrorActionPreference = 'Continue'
    try {
        $result = & $Block 2>&1 | ForEach-Object { "$_" } | Out-String
        if ([string]::IsNullOrWhiteSpace($result)) {
            $lines += 'not available'
        } else {
            $lines += $result.TrimEnd()
        }
    } catch {
        $lines += ('not available: ' + $_.Exception.Message)
    } finally {
        $ErrorActionPreference = $previous
    }
    $lines += ''
    return $lines
}

$computer = Get-CimInstance Win32_ComputerSystem
$os = Get-CimInstance Win32_OperatingSystem
$cpu = Get-CimInstance Win32_Processor | Select-Object -First 1
$disks = Get-CimInstance Win32_LogicalDisk -Filter "DriveType=3"

$report = @()
$report += 'StudentsJob evaluation environment'
$report += ('recorded_at: ' + (Get-Date).ToString('o'))
$report += ('hostname: ' + $env:COMPUTERNAME)
$report += ('os: ' + $os.Caption + ' ' + $os.Version + ' build ' + $os.BuildNumber)
$report += ('architecture: ' + $os.OSArchitecture)
$report += ('cpu: ' + $cpu.Name.Trim())
$report += ('cpu_cores: ' + $cpu.NumberOfCores)
$report += ('cpu_logical_processors: ' + $cpu.NumberOfLogicalProcessors)
$report += ('memory_bytes: ' + $computer.TotalPhysicalMemory)
foreach ($disk in $disks) {
    $report += ('disk_' + $disk.DeviceID + '_size_bytes: ' + $disk.Size)
    $report += ('disk_' + $disk.DeviceID + '_free_bytes: ' + $disk.FreeSpace)
}
$report += ''

$report += Invoke-Captured 'php' { php -v }
$report += Invoke-Captured 'composer' { composer --version }
$report += Invoke-Captured 'node' { node -v }
$report += Invoke-Captured 'npm' { npm -v }
$report += Invoke-Captured 'java' { java -version }
$report += Invoke-Captured 'mysql' {
    $mysql = Get-Command mysql -ErrorAction SilentlyContinue
    if ($mysql) { mysql --version } else {
        $laragonMysql = Get-ChildItem 'C:\laragon\bin\mysql' -Recurse -Filter 'mysql.exe' -ErrorAction SilentlyContinue | Select-Object -First 1
        if ($laragonMysql) { & $laragonMysql.FullName --version } else { 'mysql client not on PATH' }
    }
}
$report += Invoke-Captured 'apache' {
    $httpd = Get-ChildItem 'C:\laragon\bin\apache' -Recurse -Filter 'httpd.exe' -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($httpd) { & $httpd.FullName -v } else { 'httpd not found under Laragon' }
}
$report += Invoke-Captured 'jmeter' {
    if ($env:JMETER_HOME -and (Test-Path (Join-Path $env:JMETER_HOME 'bin\jmeter.bat'))) {
        & (Join-Path $env:JMETER_HOME 'bin\jmeter.bat') --version
    } elseif (Get-Command jmeter -ErrorAction SilentlyContinue) {
        jmeter --version
    } else {
        'JMeter not found. Set JMETER_HOME before the load runs.'
    }
}

Push-Location $root
try {
    $report += Invoke-Captured 'git_commit' { git rev-parse HEAD }
    $report += Invoke-Captured 'git_branch' { git rev-parse --abbrev-ref HEAD }
    $report += Invoke-Captured 'git_tag' {
        $tag = git describe --tags --exact-match 2>$null
        if ($tag) { $tag } else { 'no exact tag on HEAD' }
    }
    $report += Invoke-Captured 'git_describe' { git describe --tags --always --dirty }
    $report += Invoke-Captured 'git_status' { git status --porcelain }
} finally {
    Pop-Location
}

$report | Set-Content -Path $outFile -Encoding UTF8
Write-Output $outFile
