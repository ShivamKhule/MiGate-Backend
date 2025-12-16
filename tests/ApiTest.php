<?php
// Simple API test script to verify functionality

// Test database connection
echo "Testing database connection...\n";

try {
    require_once __DIR__ . '/../app/config/database.php';
    require_once __DIR__ . '/../app/core/Database.php';
    
    $dbConfig = require __DIR__ . '/../app/config/database.php';
    $db = Database::connect($dbConfig);
    
    echo "✓ Database connection successful\n";
    
    // Test if required tables exist
    $requiredTables = [
        'users', 'societies', 'visitors', 'charge_heads', 'invoices', 
        'groups', 'announcements', 'amenities', 'tickets', 'assets',
        'security_alerts', 'vehicles', 'roles', 'pets', 'products',
        'audit_logs', 'services', 'covid_guidelines'
    ];
    
    foreach ($requiredTables as $table) {
        try {
            $stmt = $db->prepare("SELECT 1 FROM {$table} LIMIT 1");
            $stmt->execute();
            echo "✓ Table '{$table}' exists\n";
        } catch (PDOException $e) {
            echo "⚠ Table '{$table}' may not exist: " . $e->getMessage() . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
}

// Test JWT helper functions
echo "\nTesting JWT helper functions...\n";

try {
    require_once __DIR__ . '/../app/helpers/jwt_helper.php';
    
    $testPayload = [
        'uid' => 1,
        'role' => 'admin',
        'society_id' => 1
    ];
    
    $token = jwt_encode($testPayload);
    echo "✓ JWT encoding successful\n";
    
    $decoded = jwt_decode_token($token);
    echo "✓ JWT decoding successful\n";
    
    if ($decoded['uid'] === 1 && $decoded['role'] === 'admin') {
        echo "✓ JWT payload validation successful\n";
    } else {
        echo "✗ JWT payload validation failed\n";
    }
    
} catch (Exception $e) {
    echo "✗ JWT helper functions failed: " . $e->getMessage() . "\n";
}

// Test core classes
echo "\nTesting core classes...\n";

try {
    require_once __DIR__ . '/../app/core/Model.php';
    require_once __DIR__ . '/../app/core/Response.php';
    
    // Test Model class
    class TestModel extends Model {
        public function testConnection() {
            return $this->db !== null;
        }
    }
    
    $model = new TestModel();
    if ($model->testConnection()) {
        echo "✓ Model class instantiation successful\n";
    } else {
        echo "✗ Model class instantiation failed\n";
    }
    
    echo "✓ Response class loaded successfully\n";
    
} catch (Exception $e) {
    echo "✗ Core classes test failed: " . $e->getMessage() . "\n";
}

// Test middleware
echo "\nTesting middleware...\n";

try {
    require_once __DIR__ . '/../app/middleware/AuthMiddleware.php';
    require_once __DIR__ . '/../app/middleware/RoleMiddleware.php';
    
    echo "✓ Middleware classes loaded successfully\n";
    
} catch (Exception $e) {
    echo "✗ Middleware test failed: " . $e->getMessage() . "\n";
}

// Test controllers
echo "\nTesting controllers...\n";

try {
    // Test a few key controllers
    require_once __DIR__ . '/../app/modules/auth/AuthController.php';
    require_once __DIR__ . '/../app/modules/admin/AdminController.php';
    
    echo "✓ AuthController loaded successfully\n";
    echo "✓ AdminController loaded successfully\n";
    
} catch (Exception $e) {
    echo "✗ Controllers test failed: " . $e->getMessage() . "\n";
}

// Test helpers
echo "\nTesting helpers...\n";

try {
    require_once __DIR__ . '/../app/helpers/uploader.php';
    require_once __DIR__ . '/../app/helpers/notification_helper.php';
    
    $uploader = new Uploader();
    echo "✓ Uploader class instantiated successfully\n";
    
    $notificationHelper = new NotificationHelper();
    echo "✓ NotificationHelper class instantiated successfully\n";
    
} catch (Exception $e) {
    echo "✗ Helpers test failed: " . $e->getMessage() . "\n";
}

echo "\n=== API Test Summary ===\n";
echo "Basic functionality tests completed. For comprehensive testing, please run individual module tests.\n";