# Shared helpers for the T2 local scripts (Windows PowerShell 5.1+).
$ErrorActionPreference = 'Stop'
$ProgressPreference = 'SilentlyContinue'
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12

$Root      = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path
$Tools     = Join-Path $Root '.local'
$PhpDir    = Join-Path $Tools 'php'
$PhpExe    = Join-Path $PhpDir 'php.exe'
$Composer  = Join-Path $Tools 'composer.phar'
$MysqlDir  = Join-Path $Tools 'mysql'
$MysqlData = Join-Path $Tools 'mysql-data'
$MysqlIni  = Join-Path $Tools 'my.ini'
$MysqlPort = 3307
$AppPort   = 8000
$DbName    = 't2_store'

function Write-Step([string]$Text) { Write-Host ''; Write-Host "==> $Text" -ForegroundColor Yellow }
function Write-Ok([string]$Text)   { Write-Host "    $Text" -ForegroundColor Green }

function Get-File([string]$Url, [string]$OutFile) {
    $curl = Get-Command curl.exe -ErrorAction SilentlyContinue
    if ($curl) {
        & $curl.Source -L --fail --silent --show-error --retry 3 -o $OutFile $Url
        if ($LASTEXITCODE -ne 0) { throw "Download failed: $Url" }
    } else {
        Invoke-WebRequest -Uri $Url -OutFile $OutFile -UseBasicParsing
    }
}

function Test-Url([string]$Url) {
    $curl = Get-Command curl.exe -ErrorAction SilentlyContinue
    if ($curl) {
        & $curl.Source -sIL --fail -o NUL $Url 2>$null
        return ($LASTEXITCODE -eq 0)
    }
    try { Invoke-WebRequest -Uri $Url -Method Head -UseBasicParsing | Out-Null; return $true } catch { return $false }
}

function Expand-Zip([string]$Zip, [string]$Destination) {
    New-Item -ItemType Directory -Force -Path $Destination | Out-Null
    $tar = Get-Command tar.exe -ErrorAction SilentlyContinue
    if ($tar) {
        & $tar.Source -xf $Zip -C $Destination
        if ($LASTEXITCODE -ne 0) { throw "Could not extract $Zip" }
    } else {
        Expand-Archive -Path $Zip -DestinationPath $Destination -Force
    }
}

function Test-Port([int]$Port) {
    # Is something listening on 127.0.0.1:$Port? (built-in cmdlet, no sockets opened)
    $listener = Get-NetTCPConnection -LocalPort $Port -State Listen -ErrorAction SilentlyContinue
    return [bool]$listener
}

# Runs a native program, shows (and logs) stdout + stderr, throws on a non-zero exit.
function Invoke-Native([string]$Exe, [string[]]$Arguments) {
    $previous = $ErrorActionPreference
    $ErrorActionPreference = 'Continue'
    try {
        & $Exe @Arguments 2>&1 | ForEach-Object { "$_" } | Out-Host
        $code = $LASTEXITCODE
    } finally {
        $ErrorActionPreference = $previous
    }
    if ($code -ne 0) { throw "$(Split-Path $Exe -Leaf) $($Arguments -join ' ') failed (exit $code)" }
}

function Invoke-Php { Invoke-Native $PhpExe ([string[]]$args) }

function Start-Mysql {
    if (Test-Port $MysqlPort) { Write-Ok "MySQL already running on port $MysqlPort"; return }
    $mysqld = Join-Path $MysqlDir 'bin\mysqld.exe'
    Start-Process -FilePath $mysqld -ArgumentList "--defaults-file=`"$MysqlIni`"" -WindowStyle Minimized
    for ($i = 0; $i -lt 60; $i++) {
        Start-Sleep -Milliseconds 500
        if (Test-Port $MysqlPort) { Write-Ok "MySQL is running on 127.0.0.1:$MysqlPort"; return }
    }
    throw "MySQL did not start. See $MysqlData\*.err"
}

function Stop-Mysql {
    if (-not (Test-Port $MysqlPort)) { Write-Ok 'MySQL is not running'; return }
    & (Join-Path $MysqlDir 'bin\mysqladmin.exe') -u root -h 127.0.0.1 -P $MysqlPort shutdown
    Write-Ok 'MySQL stopped'
}

function Start-App([switch]$Open) {
    if (Test-Port $AppPort) {
        Write-Ok "The site is already running on http://127.0.0.1:$AppPort"
    } else {
        Start-Process -FilePath $PhpExe -ArgumentList 'artisan', 'serve', '--host=127.0.0.1', "--port=$AppPort" -WorkingDirectory $Root -WindowStyle Minimized
        for ($i = 0; $i -lt 40; $i++) {
            Start-Sleep -Milliseconds 500
            if (Test-Port $AppPort) { break }
        }
        Write-Ok "Site running on http://127.0.0.1:$AppPort (minimised window 'php')"
    }
    if ($Open) { Start-Process "http://127.0.0.1:$AppPort" }
}
