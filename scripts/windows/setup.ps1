# T2 one-time local setup for Windows.
# Downloads a private PHP + MySQL into .\.local (no admin rights, nothing installed
# system-wide), installs Composer packages, creates and seeds the database, runs the
# tests and opens the site. Safe to run again: finished steps are skipped.
param([switch]$NoOpen, [switch]$NoTests)

. (Join-Path $PSScriptRoot 't2-helpers.ps1')

New-Item -ItemType Directory -Force -Path $Tools, (Join-Path $Root 'storage\logs') | Out-Null
$log = Join-Path $Root 'storage\logs\setup.log'
Start-Transcript -Path $log -Force | Out-Null

try {
    Set-Location $Root

    # ------------------------------------------------------------------ VC++ runtime
    # PHP and MySQL for Windows need the Microsoft Visual C++ 2015-2022 runtime (x64).
    $sys = Join-Path $env:WINDIR 'System32'
    if (-not ((Test-Path (Join-Path $sys 'vcruntime140.dll')) -and (Test-Path (Join-Path $sys 'vcruntime140_1.dll')) -and (Test-Path (Join-Path $sys 'msvcp140.dll')))) {
        Write-Step 'Microsoft Visual C++ runtime (Windows will ask for permission)'
        $redist = Join-Path $Tools 'vc_redist.x64.exe'
        Get-File 'https://aka.ms/vs/17/release/vc_redist.x64.exe' $redist
        Start-Process -FilePath $redist -ArgumentList '/install', '/passive', '/norestart' -Verb RunAs -Wait
        Remove-Item $redist -Force -ErrorAction SilentlyContinue
    }

    # ------------------------------------------------------------------ PHP
    Write-Step 'PHP 8.4 (portable)'
    if (-not (Test-Path $PhpExe)) {
        $zipName = $null
        $sha256 = $null
        try {
            $releases = (Invoke-WebRequest -Uri 'https://windows.php.net/downloads/releases/releases.json' -UseBasicParsing).Content | ConvertFrom-Json
            $branch = if ($releases.'8.4') { $releases.'8.4' } else { $releases.'8.3' }
            $build = $branch.'nts-vs17-x64'
            $zipName = $build.zip.path
            $sha256 = $build.zip.sha256
        } catch {
            Write-Ok 'releases.json unavailable, reading the download listing instead'
        }
        if (-not $zipName) {
            $listing = (Invoke-WebRequest -Uri 'https://windows.php.net/downloads/releases/' -UseBasicParsing).Content
            $found = [regex]::Matches($listing, 'php-8\.4\.(\d+)-nts-Win32-vs17-x64\.zip') |
                Sort-Object { [int]$_.Groups[1].Value } -Descending | Select-Object -First 1
            if (-not $found) { throw 'Could not find a PHP 8.4 NTS x64 build on windows.php.net' }
            $zipName = $found.Value
        }
        $zip = Join-Path $Tools $zipName
        Write-Ok "Downloading $zipName"
        Get-File "https://windows.php.net/downloads/releases/$zipName" $zip
        $hash = (Get-FileHash $zip -Algorithm SHA256).Hash.ToLower()
        if ($sha256 -and $hash -ne $sha256.ToLower()) { throw 'PHP download checksum mismatch' }
        Expand-Zip $zip $PhpDir
        Remove-Item $zip -Force
    }

    $ini = Join-Path $PhpDir 'php.ini'
    if (-not (Test-Path $ini)) {
        $content = Get-Content (Join-Path $PhpDir 'php.ini-development') -Raw
        $content = $content -replace ';\s*extension_dir = "ext"', 'extension_dir = "ext"'
        foreach ($ext in 'curl', 'fileinfo', 'intl', 'mbstring', 'openssl', 'pdo_mysql', 'pdo_sqlite', 'sqlite3', 'zip', 'sodium') {
            $content = $content -replace ";extension=$ext\b", "extension=$ext"
        }
        $content = $content -replace 'memory_limit = \d+M', 'memory_limit = 512M'
        Set-Content -Path $ini -Value $content -Encoding ASCII
    }

    & $PhpExe -v | Out-Null
    if ($LASTEXITCODE -ne 0) {
        throw 'PHP could not start. Install the Microsoft Visual C++ Redistributable (x64) from https://aka.ms/vs/17/release/vc_redist.x64.exe and run setup again.'
    }
    Write-Ok ((& $PhpExe -r 'echo PHP_VERSION;') + ' ready')

    # ------------------------------------------------------------------ Composer
    Write-Step 'Composer'
    if (-not (Test-Path $Composer)) {
        Get-File 'https://getcomposer.org/download/latest-stable/composer.phar' $Composer
    }
    Write-Ok (& $PhpExe $Composer --version --no-ansi)

    # ------------------------------------------------------------------ MySQL
    Write-Step 'MySQL 8.4 LTS (portable, port 3307)'
    $mysqld = Join-Path $MysqlDir 'bin\mysqld.exe'
    if (-not (Test-Path $mysqld)) {
        $url = $null
        foreach ($patch in 16, 15, 14, 13, 12, 11) {
            foreach ($candidate in "https://cdn.mysql.com/Downloads/MySQL-8.4/mysql-8.4.$patch-winx64.zip",
                                   "https://cdn.mysql.com/archives/mysql-8.4/mysql-8.4.$patch-winx64.zip") {
                if (Test-Url $candidate) { $url = $candidate; break }
            }
            if ($url) { break }
        }
        if (-not $url) { throw 'Could not find a MySQL 8.4 Windows ZIP on cdn.mysql.com' }

        $zip = Join-Path $Tools 'mysql.zip'
        Write-Ok "Downloading $url (about 270 MB)"
        Get-File $url $zip
        $staging = Join-Path $Tools 'mysql-extract'
        Expand-Zip $zip $staging
        $inner = Get-ChildItem $staging -Directory | Select-Object -First 1
        Move-Item $inner.FullName $MysqlDir
        Remove-Item $staging, $zip -Recurse -Force
        # Debug symbols are not needed to run the server.
        Get-ChildItem $MysqlDir -Recurse -Include *.pdb | Remove-Item -Force
    }

    if (-not (Test-Path $MysqlIni)) {
        $base = $MysqlDir -replace '\\', '/'
        $data = $MysqlData -replace '\\', '/'
        @"
[mysqld]
basedir=$base
datadir=$data
port=$MysqlPort
bind-address=127.0.0.1
mysqlx=OFF
character-set-server=utf8mb4
collation-server=utf8mb4_unicode_ci
"@ | Set-Content -Path $MysqlIni -Encoding ASCII
    }

    if (-not (Test-Path $MysqlData)) {
        Write-Ok 'Initialising the data directory'
        Invoke-Native $mysqld @("--defaults-file=$MysqlIni", '--initialize-insecure', '--console')
    }

    Start-Mysql
    Invoke-Native (Join-Path $MysqlDir 'bin\mysql.exe') @('-u', 'root', '-h', '127.0.0.1', '-P', "$MysqlPort", '-e', "CREATE DATABASE IF NOT EXISTS $DbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;")
    Write-Ok "Database '$DbName' ready"

    # ------------------------------------------------------------------ Laravel
    Write-Step 'Laravel application'
    $envFile = Join-Path $Root '.env'
    if (-not (Test-Path $envFile)) {
        (Get-Content (Join-Path $Root '.env.example') -Raw) -replace 'DB_PORT=3306', "DB_PORT=$MysqlPort" |
            Set-Content -Path $envFile -Encoding UTF8
    }

    Invoke-Php $Composer install --no-interaction --prefer-dist --no-progress
    if ((Get-Content $envFile -Raw) -match 'APP_KEY=\s*(\r?\n|$)') { Invoke-Php artisan key:generate --force }
    Invoke-Php artisan migrate --seed --force

    if (-not (Test-Path (Join-Path $Root 'public\build\manifest.json'))) {
        throw 'Front-end assets (public\build) are missing. Run: npm install && npm run build'
    }

    if (-not $NoTests) {
        Write-Step 'Tests'
        try { Invoke-Php artisan test } catch { Write-Host '    Some tests failed (see above). Starting the site anyway.' -ForegroundColor Red }
    }

    Write-Step 'Starting the site'
    Start-App -Open:(-not $NoOpen)

    Write-Host ''
    Write-Host 'T2 is set up. Next time just double-click start.bat.' -ForegroundColor Green
}
catch {
    Write-Host ''
    Write-Host "SETUP FAILED: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}
finally {
    Stop-Transcript | Out-Null
}
