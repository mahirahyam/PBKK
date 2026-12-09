$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
if (-not (Get-Command composer -ErrorAction SilentlyContinue)) { throw 'Composer belum tersedia di PATH.' }
if (-not (Get-Command php -ErrorAction SilentlyContinue)) { throw 'PHP belum tersedia di PATH.' }
if (-not (Test-Path runtime/artisan)) {
    composer create-project laravel/laravel runtime "^12.0" --no-interaction
    if ($LASTEXITCODE -ne 0) { throw 'Instalasi Laravel gagal.' }
}
foreach ($folder in @('app','routes','resources','public')) {
    Copy-Item -Path "$folder/*" -Destination "runtime/$folder" -Recurse -Force
}
Set-Location runtime
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
$config = Get-Content .env -Raw
foreach ($pair in @(@('SESSION_DRIVER','file'),@('CACHE_STORE','file'),@('QUEUE_CONNECTION','sync'),@('APP_ENV','local'),@('APP_DEBUG','true'))) {
    $key = $pair[0]; $value = $pair[1]
    if ($config -match "(?m)^$key=.*$") { $config = $config -replace "(?m)^$key=.*$", "$key=$value" } else { $config += "`r`n$key=$value" }
}
[System.IO.File]::WriteAllText((Join-Path (Get-Location).Path '.env'), $config, [System.Text.UTF8Encoding]::new($false))
if ($config -notmatch '(?m)^APP_KEY=.+') { php artisan key:generate; if ($LASTEXITCODE -ne 0) { throw 'Gagal membuat APP_KEY.' } }
php artisan config:clear
php artisan route:list
