<?php

use Illuminate\Contracts\Console\Kernel;
use Symfony\Component\Console\Output\ConsoleOutput;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$base = dirname(__DIR__, 2);
chdir($base);

$dataPath = basename($base) === 'public_html' ? dirname($base).'/takato_data' : $base;
$envFile = $dataPath.'/.env';
$storage = $dataPath.'/storage';

if (! is_file($envFile)) {
    fwrite(STDERR, "Buat takato_data/.env dari deploy/hostinger/.env.example dan lengkapi konfigurasi.\n");
    exit(1);
}

foreach (['app/private', 'app/public', 'framework/cache/data', 'framework/sessions', 'framework/views', 'logs'] as $directory) {
    $path = $storage.'/'.$directory;
    if (! is_dir($path) && ! mkdir($path, 0755, true) && ! is_dir($path)) {
        fwrite(STDERR, "Gagal menyiapkan folder storage.\n");
        exit(1);
    }
}

$lock = fopen($storage.'/framework/deploy.lock', 'c');
if (! $lock || ! flock($lock, LOCK_EX | LOCK_NB)) {
    fwrite(STDERR, "Setup lain masih berjalan atau storage tidak dapat ditulis.\n");
    exit(1);
}

try {
    $version = hash_init('sha256');
    $files = [
        $envFile,
        $base.'/composer.lock',
        $base.'/bootstrap/app.php',
        ...glob($base.'/config/*.php'),
        ...glob($base.'/routes/*.php'),
        ...glob($base.'/database/migrations/*.php'),
    ];
    foreach ($files as $file) {
        hash_update_file($version, $file);
    }
    $deploymentVersion = $storage.'/framework/deployment-version';
    $fingerprint = hash_final($version);

    $configCache = $base.'/bootstrap/cache/config.php';
    if (is_file($configCache) && is_file($deploymentVersion) && trim(file_get_contents($deploymentVersion)) === $fingerprint) {
        exit(0);
    }

    if (is_file($configCache) && ! unlink($configCache)) {
        throw new RuntimeException('Cache konfigurasi lama tidak dapat dibersihkan.');
    }

    require $base.'/vendor/autoload.php';
    $app = require $base.'/bootstrap/app.php';
    $kernel = $app->make(Kernel::class);
    $kernel->bootstrap();

    if (! $app->environment('production') || config('app.debug')) {
        throw new RuntimeException('Gunakan APP_ENV=production dan APP_DEBUG=false.');
    }

    $output = new ConsoleOutput();
    if (! config('app.key') && $kernel->call('key:generate', ['--force' => true], $output) !== 0) {
        throw new RuntimeException('APP_KEY gagal dibuat.');
    }

    if ($kernel->call('migrate', ['--force' => true], $output) !== 0) {
        throw new RuntimeException('Migrasi gagal.');
    }

    if (! \App\Models\User::where('role', 'owner')->exists()) {
        if ($kernel->call('db:seed', ['--force' => true], $output) !== 0) {
            throw new RuntimeException('Pembuatan akun owner gagal.');
        }
    }

    if ($kernel->call('optimize', [], $output) !== 0) {
        throw new RuntimeException('Pembuatan cache Laravel gagal.');
    }

    if (file_put_contents($deploymentVersion, $fingerprint) === false) {
        throw new RuntimeException('Versi konfigurasi tidak dapat disimpan.');
    }

    fwrite(STDOUT, "Setup Takato selesai. Uji /up dan /login.\n");
} catch (Throwable $exception) {
    fwrite(STDERR, 'Setup gagal. '.$exception->getMessage().PHP_EOL);
    exit(1);
} finally {
    fclose($lock);
}
