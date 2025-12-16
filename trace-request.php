<?php
/**
 * Request tracing tool
 */

echo "<h1>Request Tracing</h1>\n";

echo "<h2>Server Variables</h2>\n";
echo "<pre>\n";
foreach ($_SERVER as $key => $value) {
    if (strpos($key, 'REQUEST') !== false || 
        strpos($key, 'SCRIPT') !== false || 
        strpos($key, 'PATH') !== false ||
        strpos($key, 'URI') !== false ||
        $key === 'HTTP_HOST' ||
        $key === 'DOCUMENT_ROOT') {
        echo htmlspecialchars($key) . " => " . htmlspecialchars($value) . "\n";
    }
}
echo "</pre>\n";

echo "<h2>Request Analysis</h2>\n";
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$pathInfo = $_SERVER['PATH_INFO'] ?? '';

echo "<p>REQUEST_URI: " . htmlspecialchars($requestUri) . "</p>\n";
echo "<p>SCRIPT_NAME: " . htmlspecialchars($scriptName) . "</p>\n";
echo "<p>PATH_INFO: " . htmlspecialchars($pathInfo) . "</p>\n";

// Analyze the request
echo "<h3>Analysis</h3>\n";
if (strpos($requestUri, '/mygate-backend-FULL/public/') !== false) {
    echo "<p>✓ Request contains expected path prefix</p>\n";
} else {
    echo "<p>⚠ Request does not contain expected path prefix</p>\n";
}

// Try to determine what the routing should do
$basePath = '/mygate-backend-FULL/public';
if (strpos($requestUri, $basePath) === 0) {
    $processedUri = substr($requestUri, strlen($basePath));
    echo "<p>Processed URI (after removing base path): " . htmlspecialchars($processedUri) . "</p>\n";
    
    if (strpos($processedUri, '/api/') === 0) {
        echo "<p>✓ URI correctly prefixed with /api/</p>\n";
    } else {
        echo "<p>⚠ URI not prefixed with /api/, adding prefix</p>\n";
        $processedUri = '/api' . $processedUri;
        echo "<p>Final processed URI: " . htmlspecialchars($processedUri) . "</p>\n";
    }
} else {
    echo "<p>⚠ Could not identify base path in request URI</p>\n";
}

echo "<h2>Possible Solutions</h2>\n";
echo "<ol>\n";
echo "<li>Ensure .htaccess is being processed by Apache</li>\n";
echo "<li>Verify that mod_rewrite is enabled</li>\n";
echo "<li>Check Apache configuration for AllowOverride settings</li>\n";
echo "<li>Try accessing <a href='/mygate-backend-FULL/public/api/test'>/mygate-backend-FULL/public/api/test</a> directly</li>\n";
echo "<li>If direct access works, the issue is with URL rewriting</li>\n";
echo "</ol>\n";