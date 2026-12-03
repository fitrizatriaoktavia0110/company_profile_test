<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Vercel serverless: hanya /tmp yang writable.
$storage = '/tmp/storage';
foreach (['framework/views', 'framework/cache', 'framework/sessions', 'logs', 'app/public'] as $dir) {
    $path = $storage.'/'.$dir;
    if (!is_dir($path)) {
        mkdir($path, 0777, true);
    }
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

$app->useStoragePath($storage);

$app->handleRequest(Request::capture());
