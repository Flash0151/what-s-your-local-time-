<?php

use Illuminate\Http\Request;

// Force error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {
    // 1. Check if vendor/autoload.php exists
    $autoload = __DIR__ . '/../vendor/autoload.php';
    if (!file_exists($autoload)) {
        die("Error: vendor/autoload.php not found. Did composer install run correctly? Checked path: $autoload");
    }
    require $autoload;

    // 2. Check if bootstrap/app.php exists
    $bootstrap = __DIR__ . '/../bootstrap/app.php';
    if (!file_exists($bootstrap)) {
        die("Error: bootstrap/app.php not found. Checked path: $bootstrap");
    }
    $app = require_once $bootstrap;

    // 3. Handle the request
    $request = Request::capture();
    $app->handleRequest($request);

} catch (\Throwable $e) {
    echo "<h1>Critical Error</h1>";
    echo "<p><strong>Message:</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>File:</strong> " . $e->getFile() . " on line " . $e->getLine() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
