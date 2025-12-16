#!/bin/bash

# MiGate API Tests Runner

echo "========================================="
echo "    MiGate Backend API Tests Runner      "
echo "========================================="

# Create test database
echo "Creating test database..."
mysql -u root -e "DROP DATABASE IF EXISTS mygate_test; CREATE DATABASE mygate_test;" 2>/dev/null

# Import schema
echo "Importing database schema..."
mysql -u root mygate_test < database/migate.sql 2>/dev/null

# Run PHP tests
echo "Running PHP tests..."
php tests/ApiTest.php

echo ""
echo "========================================="
echo "           Test Execution Complete       "
echo "========================================="
echo ""
echo "Next steps:"
echo "1. Run individual module tests"
echo "2. Test API endpoints with Postman or curl"
echo "3. Verify database operations"
echo "4. Check logs for any errors"