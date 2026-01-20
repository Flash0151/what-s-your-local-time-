<?php

use Illuminate\Http\Request;

// 1. Force error reporting ON immediately
error_reporting(E_ALL);
ini_set('display_errors', '1');

define('LARAVEL_START', microtime(true));

try {
    // 2. Register the Composer autoloader...
    if (!file_exists(__DIR__.'/../vendor/autoload.php')) {
        throw new Exception('vendor/autoload.php not found. Did you run composer install?');
    }
    require __DIR__.'/../vendor/autoload.php';

    // 3. Bootstrap Laravel...
    if (!file_exists(__DIR__.'/../bootstrap/app.php')) {
        throw new Exception('bootstrap/app.php not found.');
    }
    $app = require_once __DIR__.'/../bootstrap/app.php';

    // 4. Handle the request
    $app->handleRequest(Request::capture());

} catch (Throwable $e) {
    // 5. If anything fails, scream the error to the screen
    echo "<h1>CRITICAL ERROR DETECTED</h1>";
    echo "<p><strong>Message:</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>File:</strong> " . $e->getFile() . " on line " . $e->getLine() . "</p>";
    echo "<h3>Stack Trace:</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    exit(1);
}
