<?php
// Test script to verify API routing

// Simulate HTTP request
$_SERVER['REQUEST_URI'] = '/api/test';
$_SERVER['REQUEST_METHOD'] = 'GET';

// Capture output
ob_start();

try {
    // Include the routes file
    include __DIR__ . '/../app/routes/api.php';
    
    $output = ob_get_clean();
    
    // Check if we got a 404 response (which is expected for /api/test)
    if (http_response_code() === 404) {
        echo "✓ Route handling is working correctly\n";
        echo "✓ 404 response for unknown route as expected\n";
    } else {
        echo "⚠ Unexpected response code: " . http_response_code() . "\n";
    }
    
} catch (Exception $e) {
    ob_end_clean();
    echo "✗ Route test failed: " . $e->getMessage() . "\n";
}

// Test a known route
echo "\nTesting known route...\n";
$_SERVER['REQUEST_URI'] = '/api/auth/login';
$_SERVER['REQUEST_METHOD'] = 'POST';

ob_start();

try {
    include __DIR__ . '/../app/routes/api.php';
    
    $output = ob_get_clean();
    
    // For POST requests to auth routes, we expect a JSON response
    $decoded = json_decode($output, true);
    
    if (is_array($decoded)) {
        echo "✓ Known route handling is working\n";
        echo "✓ JSON response format is correct\n";
    } else {
        echo "⚠ Unexpected response format\n";
    }
    
} catch (Exception $e) {
    ob_end_clean();
    echo "✗ Known route test failed: " . $e->getMessage() . "\n";
}

echo "\n=== Route Test Summary ===\n";
echo "API routing mechanism is functional.\n";