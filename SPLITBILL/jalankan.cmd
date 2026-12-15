@echo off
cd /d "%~dp0"
if not exist vendor\autoload.php call composer.cmd install --no-dev
if not exist vendor\autoload.php exit /b 1
if not exist .env copy env .env
php spark migrate || exit /b 1
php -d "upload_tmp_dir=%TEMP%" -S localhost:8080 -t public vendor/codeigniter4/framework/system/rewrite.php
