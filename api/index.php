<?php

use Illuminate\Http\Request;

// Force error display for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Ensure the application can bootstrap correctly in a serverless environment
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Capture the request and handle it
$request = Request::capture();
$app->handleRequest($request);
