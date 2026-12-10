<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([
            'AdminMiddleware' => \App\Http\Middleware\AdminMiddleware::class,
            'owner' => \App\Http\Middleware\OwnerMiddleware::class,
            'admin_or_owner' => \App\Http\Middleware\AdminOrOwnerMiddleware::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

$publicHtml = dirname(__DIR__, 2).'/public_html';
if (basename($app->basePath()) === 'takato_app' && is_dir($publicHtml)) {
    $app->usePublicPath($publicHtml);
}

if (basename($app->basePath()) === 'public_html') {
    $dataPath = dirname($app->basePath()).'/takato_data';
    $app->useEnvironmentPath($dataPath);
    $app->useStoragePath($dataPath.'/storage');
}

return $app;
