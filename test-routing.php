<?php
/**
 * Test routing logic
 */

// Simulate the routing logic from api.php
function testRouteMatching($testUri, $expectedPattern, $expectedParams = []) {
    echo "<h3>Testing URI: $testUri</h3>\n";
    
    // Apply the same logic as in api.php
    $basePath = '/mygate-backend-FULL/public';
    $uri = $testUri;
    
    // Remove base path
    if ($basePath && strpos($uri, $basePath) === 0) {
        $uri = substr($uri, strlen($basePath));
    }
    
    // Add API prefix if missing
    $apiPrefix = '/api';
    if (strpos($uri, $apiPrefix) !== 0) {
        $uri = $apiPrefix . $uri;
    }
    
    echo "<p>Processed URI: $uri</p>\n";
    
    // Test pattern matching
    if (preg_match($expectedPattern, $uri, $matches)) {
        echo "<p style='color:green;'>✓ Route matches!</p>\n";
        if (count($matches) > 1) {
            echo "<p>Parameters: ";
            for ($i = 1; $i < count($matches); $i++) {
                echo "[$i] = " . htmlspecialchars($matches[$i]) . " ";
            }
            echo "</p>\n";
        }
    } else {
        echo "<p style='color:red;'>✗ Route does NOT match pattern: " . htmlspecialchars($expectedPattern) . "</p>\n";
    }
    
    echo "<hr>\n";
}

echo "<h1>Route Matching Tests</h1>\n";

// Test the buildings route
testRouteMatching('/mygate-backend-FULL/public/api/buildings/by-society/1', '/^\/api\/buildings\/by-society\/([0-9]+)$/', ['1']);

// Test other common routes
testRouteMatching('/mygate-backend-FULL/public/api/test', '/^\/api\/test$/');

testRouteMatching('/mygate-backend-FULL/public/api/health', '/^\/api\/health$/');

testRouteMatching('/mygate-backend-FULL/public/api/auth/login', '/^\/api\/auth\/login$/');