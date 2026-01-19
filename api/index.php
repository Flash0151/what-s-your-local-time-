<?php

use Illuminate\Http\Request;

/**
 * Laravel Vercel Bridge
 * This file handles bootstrapping Laravel on Vercel's Serverless environment.
 */

// Register the Composer autoloader...
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->handleRequest(Request::capture());
