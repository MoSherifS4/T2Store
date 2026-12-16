# Starts the private MySQL server and the Laravel site, then opens the browser.
param([switch]$NoOpen)
. (Join-Path $PSScriptRoot 't2-helpers.ps1')
Set-Location $Root
if (-not (Test-Path $PhpExe)) { throw 'Run setup.bat first.' }
Write-Step 'Starting MySQL'
Start-Mysql
Write-Step 'Starting the site'
Start-App -Open:(-not $NoOpen)
