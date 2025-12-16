<?php
// Debug script to test route matching

// Simulate the route processing
$uri = $_SERVER['REQUEST_URI'] ?? '/mygate-backend-FULL/public/api/buildings/by-society/1';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

echo "Debug Route Processing\n";
echo "=====================\n";
echo "Original URI: " . $uri . "\n";
echo "Method: " . $method . "\n";

// Process URI like in api.php
$basePath = '/mygate-backend-FULL/public';
if (isset($_SERVER['SCRIPT_NAME'])) {
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
    if ($scriptDir !== '/' && $scriptDir !== '\\') {
        $basePath = rtrim($scriptDir, '/');
    }
}

echo "Base Path: " . $basePath . "\n";

// Remove the base path
if ($basePath && strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

echo "URI after base path removal: " . $uri . "\n";

// Add API prefix if missing
$apiPrefix = '/api';
if (strpos($uri, $apiPrefix) !== 0) {
    $uri = $apiPrefix . $uri;
}

echo "Final processed URI: " . $uri . "\n";

// Test route matching
$routePattern = '/^\/api\/buildings\/by-society\/([0-9]+)$/';
if (preg_match($routePattern, $uri, $matches)) {
    echo "Route matches! Society ID: " . $matches[1] . "\n";
} else {
    echo "Route does NOT match pattern: " . $routePattern . "\n";
}

echo "\nAvailable SERVER vars:\n";
foreach ($_SERVER as $key => $value) {
    if (strpos($key, 'REQUEST') !== false || strpos($key, 'SCRIPT') !== false || $key === 'HTTP_HOST') {
        echo $key . ": " . $value . "\n";
    }
}