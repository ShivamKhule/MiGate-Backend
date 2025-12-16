<?php
/**
 * Final debugging tool to identify routing issues
 */

echo "<h1>Final Debugging Tool</h1>\n";

echo "<h2>Current Request Information</h2>\n";
echo "<ul>\n";
echo "<li><strong>REQUEST_URI:</strong> " . ($_SERVER['REQUEST_URI'] ?? 'Not set') . "</li>\n";
echo "<li><strong>SCRIPT_NAME:</strong> " . ($_SERVER['SCRIPT_NAME'] ?? 'Not set') . "</li>\n";
echo "<li><strong>PATH_INFO:</strong> " . ($_SERVER['PATH_INFO'] ?? 'Not set') . "</li>\n";
echo "<li><strong>QUERY_STRING:</strong> " . ($_SERVER['QUERY_STRING'] ?? 'Not set') . "</li>\n";
echo "</ul>\n";

// Simulate the routing process step by step
$originalUri = $_SERVER['REQUEST_URI'] ?? '/mygate-backend-FULL/public/api/buildings/by-society/1';
echo "<h2>Routing Process Simulation</h2>\n";
echo "<p><strong>Original URI:</strong> " . htmlspecialchars($originalUri) . "</p>\n";

// Step 1: Parse the URI
$parsedUri = parse_url($originalUri, PHP_URL_PATH);
echo "<p><strong>Parsed URI:</strong> " . htmlspecialchars($parsedUri) . "</p>\n";

// Step 2: Remove base path
$basePath = '/mygate-backend-FULL/public';
echo "<p><strong>Base Path:</strong> " . htmlspecialchars($basePath) . "</p>\n";

if (strpos($parsedUri, $basePath) === 0) {
    $uriAfterBaseRemoval = substr($parsedUri, strlen($basePath));
    echo "<p><strong>After Base Path Removal:</strong> " . htmlspecialchars($uriAfterBaseRemoval) . "</p>\n";
} else {
    $uriAfterBaseRemoval = $parsedUri;
    echo "<p><strong>No Base Path Match - URI Unchanged:</strong> " . htmlspecialchars($uriAfterBaseRemoval) . "</p>\n";
}

// Step 3: Check for index.php in path
if (strpos($uriAfterBaseRemoval, '/index.php') === 0) {
    $uriAfterIndexRemoval = substr($uriAfterBaseRemoval, 10);
    echo "<p><strong>After index.php Removal:</strong> " . htmlspecialchars($uriAfterIndexRemoval) . "</p>\n";
} else {
    $uriAfterIndexRemoval = $uriAfterBaseRemoval;
    echo "<p><strong>No index.php in Path - URI Unchanged:</strong> " . htmlspecialchars($uriAfterIndexRemoval) . "</p>\n";
}

// Step 4: Check if API prefix is needed
if (strpos($uriAfterIndexRemoval, '/api/') !== 0) {
    // Check if it should have API prefix
    if (preg_match('/^\/(buildings|auth|visitors|admin|accounting|communications|amenities|helpdesk|security|vehicles)/', $uriAfterIndexRemoval)) {
        $finalUri = '/api' . $uriAfterIndexRemoval;
        echo "<p><strong>Added API Prefix:</strong> " . htmlspecialchars($finalUri) . "</p>\n";
    } else {
        $finalUri = $uriAfterIndexRemoval;
        echo "<p><strong>No API Prefix Needed - URI Unchanged:</strong> " . htmlspecialchars($finalUri) . "</p>\n";
    }
} else {
    $finalUri = $uriAfterIndexRemoval;
    echo "<p><strong>Already Has API Prefix - URI Unchanged:</strong> " . htmlspecialchars($finalUri) . "</p>\n";
}

echo "<h2>Route Pattern Matching</h2>\n";

// Test the specific pattern you're having trouble with
$buildingsPattern = '/^\/api\/buildings\/by-society\/([0-9]+)$/';
if (preg_match($buildingsPattern, $finalUri, $matches)) {
    echo "<p style='color:green;'><strong>✓ Buildings Route Matches!</strong></p>\n";
    echo "<p>Society ID: " . htmlspecialchars($matches[1]) . "</p>\n";
} else {
    echo "<p style='color:red;'><strong>✗ Buildings Route Does NOT Match</strong></p>\n";
    echo "<p>Pattern: " . htmlspecialchars($buildingsPattern) . "</p>\n";
    echo "<p>URI being tested: " . htmlspecialchars($finalUri) . "</p>\n";
}

echo "<h2>Recommended Actions</h2>\n";
echo "<ol>\n";
echo "<li><strong>If the pattern matches above:</strong> The routing logic is correct. The issue is with Apache configuration.</li>\n";
echo "<li><strong>Try direct access:</strong> <a href='/mygate-backend-FULL/public/index.php/api/buildings/by-society/1'>/mygate-backend-FULL/public/index.php/api/buildings/by-society/1</a></li>\n";
echo "<li><strong>Check Apache configuration:</strong> Ensure mod_rewrite is enabled and .htaccess is processed.</li>\n";
echo "<li><strong>Restart Apache:</strong> After making configuration changes.</li>\n";
echo "</ol>\n";

echo "<h2>Quick Fix URLs</h2>\n";
echo "<p>These URLs bypass routing entirely and should work immediately:</p>\n";
echo "<ul>\n";
echo "<li><a href='/mygate-backend-FULL/public/index.php/api/test'>Test Endpoint</a></li>\n";
echo "<li><a href='/mygate-backend-FULL/public/index.php/api/buildings/by-society/1'>Buildings by Society</a></li>\n";
echo "<li><a href='/mygate-backend-FULL/public/index.php/api/health'>Health Check</a></li>\n";
echo "</ul>\n";