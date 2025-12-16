<?php
/**
 * Database connection test
 */

echo "<h1>Database Connection Test</h1>\n";

try {
    // Load the database configuration
    $dbConfig = require_once __DIR__ . '/app/config/database.php';
    
    echo "<h2>Database Configuration</h2>\n";
    echo "<pre>";
    print_r($dbConfig);
    echo "</pre>\n";
    
    // Try to connect to the database
    echo "<h2>Connection Test</h2>\n";
    
    $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['db']};charset=utf8mb4";
    echo "<p>DSN: $dsn</p>\n";
    
    $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    echo "<p style='color:green;'>✓ Database connection successful!</p>\n";
    
    // Test a simple query
    echo "<h2>Simple Query Test</h2>\n";
    $stmt = $pdo->query("SELECT VERSION() as version");
    $result = $stmt->fetch();
    echo "<p>MySQL Version: " . $result['version'] . "</p>\n";
    
    // Check if required tables exist
    echo "<h2>Table Existence Check</h2>\n";
    $tablesToCheck = ['buildings', 'societies', 'flats'];
    foreach ($tablesToCheck as $table) {
        try {
            $stmt = $pdo->prepare("SELECT 1 FROM `$table` LIMIT 1");
            $stmt->execute();
            echo "<p style='color:green;'>✓ Table `$table` exists</p>\n";
        } catch (PDOException $e) {
            echo "<p style='color:orange;'>⚠ Table `$table` does not exist or is inaccessible: " . $e->getMessage() . "</p>\n";
        }
    }
    
} catch (PDOException $e) {
    echo "<p style='color:red;'>✗ Database connection failed: " . $e->getMessage() . "</p>\n";
    echo "<p>Error Code: " . $e->getCode() . "</p>\n";
} catch (Exception $e) {
    echo "<p style='color:red;'>✗ Configuration error: " . $e->getMessage() . "</p>\n";
}

echo "<h2>Troubleshooting Tips</h2>\n";
echo "<ul>\n";
echo "<li>Check that your database server is running</li>\n";
echo "<li>Verify the database credentials in your .env file</li>\n";
echo "<li>Ensure the database and tables have been created</li>\n";
echo "<li>Check that the database user has proper permissions</li>\n";
echo "</ul>\n";