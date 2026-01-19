<?php

/**
 * Laravel Vercel Bridge
 * This file handles bootstrapping Laravel on Vercel's Serverless environment.
 */

// Ensure errors are displayed during debugging if needed, 
// but Laravel usually handles this.
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

// 1. Path to the actual Laravel index.php
require __DIR__ . '/../public/index.php';
