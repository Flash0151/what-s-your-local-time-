<?php

use Illuminate\Http\Request;

// Force error reporting for debugging 500 errors on Vercel
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define('LARAVEL_START', microtime(true));

// Register the Composer autoloader...
$autoload = __DIR__.'/../vendor/autoload.php';
if (!file_exists($autoload)) {
    die('Autoload file not found at: '.$autoload);
}
require $autoload;

// Bootstrap Laravel and handle the request...
$bootstrap = __DIR__.'/../bootstrap/app.php';
if (!file_exists($bootstrap)) {
    die('Bootstrap file not found at: '.$bootstrap);
}
$app = require_once $bootstrap;

// Ensure writable directories for Vercel
if (!is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0777, true);
}

$app->handleRequest(Request::capture());
