<?php
// Isolate the HTTP smoke suite from the main database.
if (!in_array(PHP_SAPI, ['cli', 'cli-server'], true)) {
    exit;
}
foreach (['database.default.database'=>'splitbill_test','app.baseURL'=>'http://localhost:8096/'] as $key=>$value) {
    putenv("$key=$value");
    $_SERVER[$key] = $_ENV[$key] = $value;
}
if (PHP_SAPI === 'cli') {
    require __DIR__.'/../spark';
} else {
    return require __DIR__.'/../vendor/codeigniter4/framework/system/rewrite.php';
}
