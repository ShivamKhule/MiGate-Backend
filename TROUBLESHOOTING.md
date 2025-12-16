# Troubleshooting Guide for MyGate Backend

This guide helps diagnose and fix issues with the MyGate backend API routing.

## Common Issues and Solutions

### 1. 404 Errors on API Routes

**Symptom**: Accessing `http://localhost/mygate-backend-FULL/public/api/buildings/by-society/1` returns a 404 error.

**Possible Causes**:
1. .htaccess file not being processed
2. mod_rewrite not enabled
3. Incorrect base path handling
4. Apache configuration issues

## Diagnostic Tools

### 1. Basic Diagnosis
Visit: `http://localhost/mygate-backend-FULL/diagnose.php`

This checks:
- Server information
- Required PHP extensions
- Directory structure
- Apache modules

### 2. Route Matching Test
Visit: `http://localhost/mygate-backend-FULL/test-routing.php`

This tests the route matching logic without involving Apache.

### 3. Database Connection Test
Visit: `http://localhost/mygate-backend-FULL/test-database.php`

This verifies:
- Database configuration
- Connection ability
- Required tables

### 4. Request Tracing
Visit: `http://localhost/mygate-backend-FULL/trace-request.php`

This shows:
- All relevant server variables
- How the routing logic processes URIs

### 5. Direct API Test
Visit: `http://localhost/mygate-backend-FULL/public/direct-api-test.php`

This tests controller functionality without routing.

## Step-by-Step Troubleshooting

### Step 1: Check Apache Configuration
1. Ensure .htaccess files are processed:
   - Open `C:\xampp\apache\conf\httpd.conf`
   - Find the section for your document root
   - Ensure it contains `AllowOverride All` (not `AllowOverride None`)

2. Ensure mod_rewrite is enabled:
   - In `httpd.conf`, look for `LoadModule rewrite_module modules/mod_rewrite.so`
   - Make sure it's not commented out (no # at the beginning)

### Step 2: Test Direct Access
Try accessing these URLs directly:
1. `http://localhost/mygate-backend-FULL/public/api/test`
2. `http://localhost/mygate-backend-FULL/public/api/health`

### Step 3: Check .htaccess Processing
Visit: `http://localhost/mygate-backend-FULL/public/test-route.php`

If you see the test message, .htaccess is working.
If you see the .htaccess file content, it's NOT being processed.

### Step 4: Verify Rewrite Rules
The [.htaccess](file:///c%3A/xampp/htdocs/mygate-backend-FULL/public/.htaccess) file should contain:
```
RewriteEngine On
RewriteBase /
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

## Manual Testing Without Routing

If routing isn't working, you can still test the API functionality:

1. Visit: `http://localhost/mygate-backend-FULL/public/direct-api-test.php?action=getBuildings&society_id=1`

This bypasses routing and directly calls the controller methods.

## Environment-Specific Fixes

### For XAMPP Local Development:
1. Ensure virtual hosts are not interfering
2. Check that the document root is set correctly
3. Verify port 80 is not blocked

### For Hostinger Deployment:
1. Ensure the document root points to the `public` directory
2. Check that PHP version is 7.4 or higher
3. Verify database credentials in [.env](file:///c%3A/xampp/htdocs/mygate-backend-FULL/.env) file

## Additional Debugging

Enable detailed logging by temporarily adding this to [index.php](file:///c%3A/xampp/htdocs/mygate-backend-FULL/public/index.php):
```php
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');
```

Then check the `public/error.log` file for any errors.