<?php

/**
 * Laravel Vercel Bridge
 * This file handles bootstrapping Laravel on Vercel's Serverless environment.
 */

// We must require the composer autoloader and the app bootstrap manually
// if we want to ensure everything works correctly in the serverless function context.
require __DIR__ . '/../public/index.php';
