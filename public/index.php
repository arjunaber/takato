<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$basePath = dirname(__DIR__);
$storagePath = $basePath.'/storage';
if (basename(__DIR__) === 'public_html') {
    $basePath .= '/takato_app';
    $storagePath = $basePath.'/storage';
} elseif (basename($basePath) === 'public_html') {
    $storagePath = dirname($basePath).'/takato_data/storage';
}

// Determine if the application is in maintenance mode...
if (is_file($maintenance = $storagePath . '/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $basePath . '/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $basePath . '/bootstrap/app.php';
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
