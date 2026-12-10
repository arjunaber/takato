<?php

if (! is_file(__DIR__.'/vendor/autoload.php')) {
    http_response_code(503);
    header('Retry-After: 60');
    exit('Aplikasi sedang disiapkan.');
}

require __DIR__.'/public/index.php';
