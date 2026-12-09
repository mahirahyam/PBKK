$ErrorActionPreference = 'Stop'
if (!(Test-Path runtime/spark)) {
    composer create-project codeigniter4/appstarter runtime
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
}
Copy-Item -Path overlay/app/* -Destination runtime/app -Recurse -Force
New-Item -ItemType Directory -Force runtime/public/uploads | Out-Null
@'
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
database.default.hostname = localhost
database.default.database = skillforge
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
'@ | Set-Content runtime/.env -Encoding ascii
Write-Host 'Import database.sql via phpMyAdmin, then cd runtime; php spark serve'
