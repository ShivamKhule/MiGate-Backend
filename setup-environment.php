#!/usr/bin/env php
<?php
/**
 * Environment Setup Script
 * Helps configure the application for different environments
 */

echo "MyGate Backend Environment Setup\n";
echo "================================\n\n";

// Detect current environment
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$isHostinger = (strpos($host, 'hostinger') !== false || strpos($host, 'hstgr') !== false);

echo "Current Environment Detection:\n";
echo "Host: " . $host . "\n";
echo "Hostinger: " . ($isHostinger ? "Yes" : "No") . "\n\n";

// Check if .env file exists
$envFile = __DIR__ . '/.env';
if (!file_exists($envFile)) {
    echo "Creating .env file from .env.example...\n";
    if (copy(__DIR__ . '/.env.example', $envFile)) {
        echo "✓ .env file created successfully\n";
        echo "Please update the .env file with your database credentials\n";
    } else {
        echo "✗ Failed to create .env file\n";
    }
} else {
    echo "✓ .env file already exists\n";
}

// Check vendor directory
$vendorDir = __DIR__ . '/vendor';
if (!is_dir($vendorDir)) {
    echo "\n⚠ Vendor directory not found!\n";
    echo "Please run: composer install\n";
} else {
    echo "\n✓ Vendor directory found\n";
}

echo "\nSetup completed!\n";

if ($isHostinger) {
    echo "\nHostinger Deployment Notes:\n";
    echo "- Make sure your database credentials in .env are correct\n";
    echo "- Ensure the public directory is set as your document root\n";
    echo "- Check that PHP version is 7.4 or higher\n";
} else {
    echo "\nLocal Development Notes:\n";
    echo "- Update .env with your local database credentials\n";
    echo "- Serve from the public directory\n";
    echo "- Run tests to ensure everything works correctly\n";
}