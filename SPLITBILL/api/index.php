<?php

// Entry point for the PHP function. Local development still uses public/index.php.
ini_set('display_errors', '0');
$host = getenv('SPLITBILL_HOST') ?: getenv('VERCEL_PROJECT_PRODUCTION_URL') ?: getenv('VERCEL_URL');
if (!$host || !preg_match('/^[a-zA-Z0-9.-]+$/D', $host) || !getenv('DATABASE_URL')) {
    http_response_code(503);
    exit('Konfigurasi server SPLITBILL belum lengkap.');
}
$_SERVER['HTTPS'] = 'on';
$_SERVER['SERVER_PORT'] = '443';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['CI_ENVIRONMENT'] = 'production';
define('SPLITBILL_ORIGIN', 'https://' . $host . '/');

$work = sys_get_temp_dir() . '/splitbill';
foreach (['cache','logs','session','uploads','debugbar'] as $dir) {
    $path = $work . '/' . $dir;
    if (!is_dir($path) && !@mkdir($path, 0700, true) && !is_dir($path)) {
        http_response_code(503);
        exit('Penyimpanan sementara tidak tersedia.');
    }
}
define('FCPATH', dirname(__DIR__) . '/public/');
chdir(FCPATH);
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
$paths->writableDirectory = $work;
require $paths->systemDirectory . '/Boot.php';
exit(CodeIgniter\Boot::bootWeb($paths));
