<?php
/**
 * Health Check Script
 * Used to verify that the application is working correctly in any environment
 */

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/config/environment.php';

// Load configuration
$config = require_once __DIR__ . '/app/config/config.php';
$dbConfig = require_once __DIR__ . '/app/config/database.php';

header('Content-Type: application/json');

$response = [
    'status' => 'ok',
    'timestamp' => date('c'),
    'environment' => EnvironmentConfig::getConfig(),
    'config' => $config
];

// Test database connection
try {
    $db = new PDO(
        "mysql:host={$dbConfig['host']};dbname={$dbConfig['db']};charset=utf8mb4",
        $dbConfig['user'],
        $dbConfig['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    // Simple query to test connection
    $stmt = $db->query("SELECT VERSION() as version");
    $dbVersion = $stmt->fetch();
    
    $response['database'] = [
        'status' => 'connected',
        'version' => $dbVersion['version']
    ];
} catch (Exception $e) {
    $response['status'] = 'error';
    $response['database'] = [
        'status' => 'disconnected',
        'error' => $e->getMessage()
    ];
}

// Test required extensions
$extensions = ['pdo', 'json', 'mbstring'];
$missingExtensions = [];
foreach ($extensions as $extension) {
    if (!extension_loaded($extension)) {
        $missingExtensions[] = $extension;
    }
}

$response['extensions'] = [
    'required' => $extensions,
    'missing' => $missingExtensions,
    'status' => empty($missingExtensions) ? 'ok' : 'missing_extensions'
];

if (!empty($missingExtensions)) {
    $response['status'] = 'error';
}

echo json_encode($response, JSON_PRETTY_PRINT);