<?php

// Forward request dari Vercel Serverless Function ke public/index.php Laravel
// Pastikan folder cache sementara mengarah ke /tmp (karena Vercel read-only)

$_ENV['APP_CONFIG_CACHE']  = '/tmp/config.php';
$_ENV['APP_EVENTS_CACHE']  = '/tmp/events.php';
$_ENV['APP_PACKAGES_CACHE']= '/tmp/packages.php';
$_ENV['APP_ROUTES_CACHE']  = '/tmp/routes.php';
$_ENV['APP_SERVICES_CACHE']= '/tmp/services.php';
$_ENV['VIEW_COMPILED_PATH']= '/tmp';
$_ENV['CACHE_STORE']       = 'array';

// Buat direktori /tmp jika belum ada untuk view compiled
if (!is_dir('/tmp/views')) {
    @mkdir('/tmp/views', 0777, true);
}

require __DIR__ . '/../public/index.php';
