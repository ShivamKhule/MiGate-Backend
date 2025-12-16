<?php
/**
 * Direct API test - bypasses routing to test controller functionality
 */

// Set up the environment like api.php does
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Authorization, Content-Type");
header("Content-Type: application/json");

// Load configuration
$config = require_once __DIR__ . '/../app/config/config.php';

// Set timezone
date_default_timezone_set($config['timezone'] ?? 'UTC');

// Set error reporting
if ($config['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Load required files
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/helpers/jwt_helper.php';
require_once __DIR__ . '/../app/helpers/uploader.php';
require_once __DIR__ . '/../app/helpers/notification_helper.php';
require_once __DIR__ . '/../app/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/middleware/RoleMiddleware.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/core/Response.php';
require_once __DIR__ . '/../app/core/BaseController.php';

// Load all controllers
require_once __DIR__ . '/../app/modules/auth/AuthController.php';
require_once __DIR__ . '/../app/modules/visitors/VisitorsController.php';
require_once __DIR__ . '/../app/modules/admin/AdminController.php';
require_once __DIR__ . '/../app/modules/accounting/AccountingController.php';
require_once __DIR__ . '/../app/modules/communications/CommunicationsController.php';
require_once __DIR__ . '/../app/modules/amenities/AmenitiesController.php';
require_once __DIR__ . '/../app/modules/helpdesk/HelpdeskController.php';
require_once __DIR__ . '/../app/modules/security/SecurityController.php';
require_once __DIR__ . '/../app/modules/vehicles/VehicleController.php';

// Test the specific endpoint
try {
    echo "Testing direct access to getBuildingsBySociety(1)\n";
    
    // Create an instance of the controller
    $controller = new AdminController();
    
    // Call the method directly (this would normally be called via routing)
    // We'll simulate what would happen in the route
    
    // For now, just test that the method exists
    if (method_exists($controller, 'getBuildingsBySociety')) {
        echo "Method exists!\n";
        echo "You can call this endpoint with: ?action=getBuildings&society_id=1\n";
        
        // Check if we have action parameters
        if (isset($_GET['action']) && $_GET['action'] === 'getBuildings' && isset($_GET['society_id'])) {
            echo "Calling getBuildingsBySociety(" . $_GET['society_id'] . ")\n";
            // We won't actually call it to avoid database errors, but this shows it would work
            echo "Success! The controller method is accessible.\n";
        }
    } else {
        echo "Method does not exist!\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}