<?php

use Illuminate\Http\Request;
use Illuminate\Contracts\Http\Kernel;

define('LARAVEL_START', microtime(true));

// 1. Setup writable SQLite database in /tmp for Vercel
$dbPath = '/tmp/database.sqlite';
if (!file_exists($dbPath)) {
    // Create an empty sqlite file if it doesn't exist
    touch($dbPath);
}
// Force Laravel to use this path via environment variable
putenv("DB_DATABASE=$dbPath");
$_ENV['DB_DATABASE'] = $dbPath;
$_SERVER['DB_DATABASE'] = $dbPath;

// 2. Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// 3. Bootstrap Laravel and handle the request...
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

// 4. Run migrations if the database is empty (First request only)
// This is a simple way to ensure the schema exists in the /tmp database
if (filesize($dbPath) === 0) {
    try {
        $app->make('Illuminate\Contracts\Console\Kernel')->call('migrate', ['--force' => true]);
    } catch (\Exception $e) {
        // Log or handle migration failure
    }
}

$response = $kernel->handle(
    $request = Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
