# Stops the Laravel site and the private MySQL server.
. (Join-Path $PSScriptRoot 't2-helpers.ps1')
Write-Step 'Stopping the site'
Get-CimInstance Win32_Process -Filter "Name = 'php.exe'" |
    Where-Object { $_.CommandLine -like '*artisan*serve*' -or $_.CommandLine -like "*-S 127.0.0.1:$AppPort*" } |
    ForEach-Object { Stop-Process -Id $_.ProcessId -Force -ErrorAction SilentlyContinue }
Write-Ok 'Site stopped'
Write-Step 'Stopping MySQL'
Stop-Mysql
