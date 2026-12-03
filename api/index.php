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

// Package/service manifest cache juga harus writable; /var/task read-only.
$bootstrapCache = '/tmp/bootstrap/cache';
if (!is_dir($bootstrapCache)) {
    mkdir($bootstrapCache, 0777, true);
}
$app->useBootstrapPath('/tmp/bootstrap');

$app->handleRequest(Request::capture());
