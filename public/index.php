<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Authorization, Content-Type");
header("Content-Type: application/json");

// Load configuration
$config = require_once __DIR__ . '/../app/config/config.php';

// Set timezone
date_default_timezone_set($config['timezone'] ?? 'UTC');

// Set error reporting based on environment
if ($config['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/routes/api.php';