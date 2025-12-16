<?php
/**
 * Check if mod_rewrite is enabled and working
 */

echo "<h1>Mod_Rewrite Check</h1>\n";

// Check if mod_rewrite is loaded
if (in_array('mod_rewrite', apache_get_modules())) {
    echo "<p style='color:green;'>✓ mod_rewrite module is loaded</p>\n";
} else {
    echo "<p style='color:red;'>✗ mod_rewrite module is NOT loaded</p>\n";
    echo "<p>You need to enable mod_rewrite in your Apache configuration.</p>\n";
}

// Check if .htaccess is being processed
if (function_exists('apache_get_modules')) {
    echo "<h2>Apache Modules Loaded:</h2>\n";
    echo "<ul>\n";
    foreach (apache_get_modules() as $module) {
        if ($module === 'mod_rewrite') {
            echo "<li style='color:green;'>$module</li>\n";
        } else {
            echo "<li>$module</li>\n";
        }
    }
    echo "</ul>\n";
}

// Show some server information
echo "<h2>Server Information:</h2>\n";
echo "<ul>\n";
echo "<li>Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "</li>\n";
echo "<li>Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . "</li>\n";
echo "</ul>\n";

echo "<h2>To Enable mod_rewrite:</h2>\n";
echo "<ol>\n";
echo "<li>Open <code>C:\\xampp\\apache\\conf\\httpd.conf</code></li>\n";
echo "<li>Find <code>#LoadModule rewrite_module modules/mod_rewrite.so</code></li>\n";
echo "<li>Remove the <code>#</code> to uncomment the line</li>\n";
echo "<li>Find the section for your document root (usually <Directory \"" . ($_SERVER['DOCUMENT_ROOT'] ?? 'C:/xampp/htdocs') . "\">)</li>\n";
echo "<li>Change <code>AllowOverride None</code> to <code>AllowOverride All</code></li>\n";
echo "<li>Save the file and restart Apache</li>\n";
echo "</ol>\n";