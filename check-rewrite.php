<?php
// Check if mod_rewrite is enabled
if (in_array('mod_rewrite', apache_get_modules())) {
    echo "mod_rewrite is enabled\n";
} else {
    echo "mod_rewrite is NOT enabled\n";
}

// Show all loaded Apache modules
echo "Loaded Apache modules:\n";
print_r(apache_get_modules());

// Check if .htaccess is being processed
echo "\n.htaccess test - if you see this message, .htaccess is working!\n";