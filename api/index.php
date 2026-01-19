<?php

use Illuminate\Http\Request;

/**
 * Laravel Vercel Bridge
 */

// Use absolute paths for serverless environment
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->handleRequest(Request::capture());
