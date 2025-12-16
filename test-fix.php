<?php
/**
 * Test the routing fix
 */

echo "<h1>Routing Fix Test</h1>\n";

// Simulate the exact URL you're trying to access
$testUrl = '/mygate-backend-FULL/public/api/buildings/by-society/1';
echo "<p>Testing URL: " . htmlspecialchars($testUrl) . "</p>\n";

// Parse the URL
$uri = parse_url($testUrl, PHP_URL_PATH);
echo "<p>Parsed URI: " . htmlspecialchars($uri) . "</p>\n";

// Apply the same logic as in api.php
$basePath = '/mygate-backend-FULL/public';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
    echo "<p>After base path removal: " . htmlspecialchars($uri) . "</p>\n";
}

// Test the route pattern
$pattern = '/^\/api\/buildings\/by-society\/([0-9]+)$/';
if (preg_match($pattern, $uri, $matches)) {
    echo "<p style='color:green;'>✓ Route matches! Society ID: " . htmlspecialchars($matches[1]) . "</p>\n";
} else {
    echo "<p style='color:red;'>✗ Route does not match</p>\n";
    echo "<p>Pattern: " . htmlspecialchars($pattern) . "</p>\n";
}

echo "<h2>Try these URLs in your browser:</h2>\n";
echo "<ol>\n";
echo "<li><a href='/mygate-backend-FULL/public/api/test'>/mygate-backend-FULL/public/api/test</a></li>\n";
echo "<li><a href='/mygate-backend-FULL/public/api/buildings/by-society/1'>/mygate-backend-FULL/public/api/buildings/by-society/1</a></li>\n";
echo "</ol>\n";

echo "<p>If these still don't work, try these direct access URLs:</p>\n";
echo "<ol>\n";
echo "<li><a href='/mygate-backend-FULL/public/index.php/api/test'>/mygate-backend-FULL/public/index.php/api/test</a></li>\n";
echo "<li><a href='/mygate-backend-FULL/public/index.php/api/buildings/by-society/1'>/mygate-backend-FULL/public/index.php/api/buildings/by-society/1</a></li>\n";
echo "</ol>\n";