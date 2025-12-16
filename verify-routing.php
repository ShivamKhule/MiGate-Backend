<?php
/**
 * Verify routing is working correctly
 */

echo "<h1>Routing Verification</h1>\n";

// Simulate what happens when someone accesses the buildings endpoint
$testUrls = [
    '/mygate-backend-FULL/public/api/buildings/by-society/1',
    '/mygate-backend-FULL/public/api/test',
    '/mygate-backend-FULL/public/api/health',
    '/mygate-backend-FULL/public/api/auth/login'
];

echo "<h2>Route Processing Simulation</h2>\n";

foreach ($testUrls as $url) {
    echo "<h3>Processing: " . htmlspecialchars($url) . "</h3>\n";
    
    // Parse the URL to get just the path
    $parsedUrl = parse_url($url);
    $uri = $parsedUrl['path'] ?? '';
    
    echo "<p>URI: " . htmlspecialchars($uri) . "</p>\n";
    
    // Apply base path removal logic (same as in api.php)
    $basePath = '/mygate-backend-FULL/public';
    echo "<p>Base Path: " . htmlspecialchars($basePath) . "</p>\n";
    
    if ($basePath && strpos($uri, $basePath) === 0) {
        $uri = substr($uri, strlen($basePath));
        echo "<p>After Base Path Removal: " . htmlspecialchars($uri) . "</p>\n";
    }
    
    // Add API prefix if needed
    $apiPrefix = '/api';
    if (strpos($uri, $apiPrefix) !== 0) {
        $uri = $apiPrefix . $uri;
        echo "<p>After API Prefix Addition: " . htmlspecialchars($uri) . "</p>\n";
    } else {
        echo "<p>Already has API prefix</p>\n";
    }
    
    // Test against known patterns
    $patterns = [
        'buildings by society' => '/^\/api\/buildings\/by-society\/([0-9]+)$/',
        'test endpoint' => '/^\/api\/test$/',
        'health endpoint' => '/^\/api\/health$/',
        'login endpoint' => '/^\/api\/auth\/login$/'
    ];
    
    echo "<p>Pattern Matching:</p>\n<ul>\n";
    $matched = false;
    foreach ($patterns as $name => $pattern) {
        if (preg_match($pattern, $uri, $matches)) {
            echo "<li style='color:green;'>✓ Matches '$name'";
            if (count($matches) > 1) {
                echo " (Parameter: " . htmlspecialchars($matches[1]) . ")";
            }
            echo "</li>\n";
            $matched = true;
        } else {
            echo "<li style='color:gray;'>✗ Does not match '$name'</li>\n";
        }
    }
    
    if (!$matched) {
        echo "<li style='color:orange;'>⚠ No patterns matched (would return 404)</li>\n";
    }
    
    echo "</ul>\n";
    echo "<hr>\n";
}

echo "<h2>Conclusion</h2>\n";
echo "<p>If the 'buildings by society' pattern shows as matching with the correct parameter, then the routing logic itself is correct.</p>\n";
echo "<p>If it's not matching, the issue is likely in the Apache configuration or .htaccess processing.</p>\n";