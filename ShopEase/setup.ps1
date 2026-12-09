$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
if (!(Get-Command composer -ErrorAction SilentlyContinue)) { throw 'Composer belum tersedia di PATH.' }
if (!(Test-Path 'runtime/spark')) {
    composer create-project codeigniter4/appstarter runtime --no-interaction
    if ($LASTEXITCODE -ne 0) { throw 'Instalasi Composer gagal.' }
}
Copy-Item 'app/Controllers/*' 'runtime/app/Controllers/' -Force
Copy-Item 'app/Models/*' 'runtime/app/Models/' -Force
Copy-Item 'app/Views/*' 'runtime/app/Views/' -Force
Copy-Item 'app/Config/Routes.php' 'runtime/app/Config/Routes.php' -Force
New-Item -ItemType Directory -Force 'runtime/public/assets' | Out-Null
Copy-Item 'public/assets/*' 'runtime/public/assets/' -Force
if (!(Test-Path 'runtime/.env')) { Copy-Item 'env.example' 'runtime/.env' }
Write-Host 'Setup selesai. Jalankan cd runtime; php spark serve'
Write-Host 'Periksa runtime/.env: CI_ENVIRONMENT = development, database shopease11, MySQLi. Import database.sql sebelum menjalankan server.'
