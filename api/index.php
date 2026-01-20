<?php

use Illuminate\Http\Request;
use Illuminate\Contracts\Http\Kernel;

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
    
    // In Laravel 11/12, bootstrap/app.php returns an Application instance directly.
    $app = require_once __DIR__.'/../bootstrap/app.php';

    // IMPORTANT: In some environments, the framework might fail to discover providers
    // if the cache is corrupted or the filesystem is read-only.
    // Let's ensure the core services are available.
    
    $kernel = $app->make(Kernel::class);

    $response = $kernel->handle(
        $request = Request::capture()
    );

    $response->send();

    $kernel->terminate($request, $response);

} catch (Throwable $e) {
    // 5. If anything fails, scream the error to the screen
    header('HTTP/1.1 500 Internal Server Error');
    echo "<h1>CRITICAL ERROR DETECTED</h1>";
    echo "<p><strong>Message:</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>File:</strong> " . $e->getFile() . " on line " . $e->getLine() . "</p>";
    echo "<h3>Stack Trace:</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    
    // Debug info for Laravel version and path
    echo "<h3>Debug Info:</h3>";
    echo "PHP Version: " . PHP_VERSION . "<br>";
    echo "Base Path: " . (defined('LARAVEL_START') ? 'Defined' : 'Not Defined') . "<br>";
    if (isset($app)) {
        echo "Laravel Version: " . $app->version() . "<br>";
    }
    exit(1);
}
