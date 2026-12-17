$ErrorActionPreference = 'Stop'
Set-Location -LiteralPath $PSScriptRoot
if (!(Test-Path -LiteralPath '.env.cloud')) { throw 'Isi DATABASE_URL di .env.cloud terlebih dahulu.' }
$line = Get-Content -LiteralPath '.env.cloud' | Where-Object { $_ -match '^DATABASE_URL=' } | Select-Object -First 1
if (!$line) { throw 'DATABASE_URL belum diisi.' }
$url = $line.Substring(13).Trim().Trim('"').Trim("'")
if ($url -notmatch '^mysql://[^@]+@[^/]+/[^?]+') { throw 'URL MySQL harus menyertakan nama database.' }

npx.cmd --yes vercel@69.2.0 whoami
if ($LASTEXITCODE) { throw 'Jalankan npx.cmd vercel login terlebih dahulu.' }
if (!(Test-Path -LiteralPath '.vercel/project.json')) {
    npx.cmd --yes vercel@69.2.0 link --yes --project splitbill-mahirah
    if ($LASTEXITCODE) { throw 'Gagal menghubungkan proyek Vercel.' }
}
$oldUrl=$env:DATABASE_URL
$oldMode=$env:SPLITBILL_MIGRATE
try {
    $env:DATABASE_URL=$url
    $env:SPLITBILL_MIGRATE='1'
    php spark migrate
    if ($LASTEXITCODE) { throw 'Migrasi gagal. Deployment dibatalkan.' }
    $url | npx.cmd --yes vercel@69.2.0 env add DATABASE_URL --environment production --sensitive --yes
    if ($LASTEXITCODE) { throw 'Periksa DATABASE_URL pada proyek Vercel. Nilai lama tidak ditimpa.' }
} finally {
    $env:DATABASE_URL=$oldUrl
    $env:SPLITBILL_MIGRATE=$oldMode
}
npx.cmd --yes vercel@69.2.0 deploy --prod --yes --verify
if ($LASTEXITCODE) { throw 'Periksa log build atau verifikasi Vercel.' }
