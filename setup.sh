#!/bin/bash

# MiGate Backend Setup Script

echo "========================================="
echo "    MiGate Backend Setup Script          "
echo "========================================="

# Check if MySQL is installed
if ! command -v mysql &> /dev/null
then
    echo "MySQL is not installed. Please install MySQL and try again."
    exit 1
fi

echo "MySQL is installed."

# Create database
echo "Creating database..."
mysql -u root -e "CREATE DATABASE IF NOT EXISTS migate;" 2>/dev/null || {
    echo "Failed to create database. Please check your MySQL credentials."
    exit 1
}

# Import schema
echo "Importing database schema..."
mysql -u root migate < database/migate.sql 2>/dev/null || {
    echo "Failed to import schema. Please check the schema file."
    exit 1
}

echo "Database setup completed successfully!"

# Create .env file if it doesn't exist
if [ ! -f .env ]; then
    echo "Creating .env file..."
    cat > .env << EOF
DB_HOST=localhost
DB_NAME=migate
DB_USER=root
DB_PASS=
JWT_SECRET=supersecretkeyformygate
FIREBASE_KEY=your_firebase_key_here
EOF
    echo ".env file created successfully!"
else
    echo ".env file already exists. Skipping creation."
fi

echo ""
echo "========================================="
echo "           Setup Completed              "
echo "========================================="
echo ""
echo "Next steps:"
echo "1. Update the .env file with your actual database credentials"
echo "2. Configure your web server to point to the public directory"
echo "3. Run the tests to verify installation"
echo "4. Refer to API_DOCUMENTATION.md for API usage"