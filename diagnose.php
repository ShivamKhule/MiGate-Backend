<?php
/**
 * Diagnostic script to help troubleshoot routing issues
 */

echo "<h1>MyGate Backend Diagnostic</h1>\n";

// Check if we can access the API test endpoint directly
echo "<h2>Direct API Test</h2>\n";
echo "<p>Testing direct access to API test endpoint...</p>\n";

// Simulate what should happen
$testUrl = "http://localhost/mygate-backend-FULL/public/api/test";
echo "<p>Expected URL: <a href='$testUrl'>$testUrl</a></p>\n";

// Show server information
echo "<h2>Server Information</h2>\n";
echo "<ul>\n";
echo "<li>Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "</li>\n";
echo "<li>PHP Version: " . phpversion() . "</li>\n";
echo "<li>Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . "</li>\n";
echo "<li>Script Filename: " . ($_SERVER['SCRIPT_FILENAME'] ?? 'Unknown') . "</li>\n";
echo "<li>Request URI: " . ($_SERVER['REQUEST_URI'] ?? 'Unknown') . "</li>\n";
echo "</ul>\n";

// Check for required extensions
echo "<h2>Required Extensions</h2>\n";
$requiredExtensions = ['pdo', 'json', 'mbstring'];
echo "<ul>\n";
foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<li style='color:green;'>✓ $ext</li>\n";
    } else {
        echo "<li style='color:red;'>✗ $ext (MISSING)</li>\n";
    }
}
echo "</ul>\n";

// Check if mod_rewrite is available
echo "<h2>Apache Modules</h2>\n";
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "<p style='color:green;'>✓ mod_rewrite is enabled</p>\n";
    } else {
        echo "<p style='color:red;'>✗ mod_rewrite is NOT enabled</p>\n";
    }
} else {
    echo "<p>Cannot check Apache modules (not running as Apache module)</p>\n";
}

// Show directory structure
echo "<h2>Directory Check</h2>\n";
$requiredDirs = ['app', 'public', 'vendor', 'database'];
echo "<ul>\n";
foreach ($requiredDirs as $dir) {
    if (is_dir(__DIR__ . '/' . $dir)) {
        echo "<li style='color:green;'>✓ $dir</li>\n";
    } else {
        echo "<li style='color:red;'>✗ $dir (MISSING)</li>\n";
    }
}
echo "</ul>\n";

echo "<h2>Troubleshooting Steps</h2>\n";
echo "<ol>\n";
echo "<li>Ensure Apache is running and accessible</li>\n";
echo "<li>Verify that .htaccess files are being processed (AllowOverride setting)</li>\n";
echo "<li>Check that mod_rewrite is enabled in Apache</li>\n";
echo "<li>Try accessing the API test endpoint directly: <a href='/mygate-backend-FULL/public/api/test'>/mygate-backend-FULL/public/api/test</a></li>\n";
echo "<li>If direct access works, the issue is with URL rewriting</li>\n";
echo "</ol>\n";