<?php

use Illuminate\Http\Request;

// 1. Force the most aggressive error reporting possible
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

// 2. Custom Exception Handler to bypass Laravel's silent 500s
set_exception_handler(function ($e) {
    echo "<h1>PHP Fatal Exception</h1>";
    echo "<p><strong>Message:</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>File:</strong> " . $e->getFile() . " on line " . $e->getLine() . "</p>";
    echo "<h3>Stack Trace:</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    exit(1);
});

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    echo "<h1>PHP Runtime Error</h1>";
    echo "<p><strong>Error [$errno]:</strong> $errstr</p>";
    echo "<p><strong>File:</strong> $errfile on line $errline</p>";
    exit(1);
});

define('LARAVEL_START', microtime(true));

// 3. Absolute path checks
$baseDir = dirname(__DIR__);
$autoload = $baseDir . '/vendor/autoload.php';
$bootstrap = $baseDir . '/bootstrap/app.php';

if (!file_exists($autoload)) {
    die("CRITICAL ERROR: vendor/autoload.php missing. Base directory: $baseDir");
}
require $autoload;

if (!file_exists($bootstrap)) {
    die("CRITICAL ERROR: bootstrap/app.php missing. Base directory: $baseDir");
}
$app = require_once $bootstrap;

// 4. Handle request
try {
    $request = Request::capture();
    $app->handleRequest($request);
} catch (\Throwable $t) {
    echo "<h1>Request Handling Error</h1>";
    echo "<p>" . $t->getMessage() . "</p>";
    echo "<pre>" . $t->getTraceAsString() . "</pre>";
}
