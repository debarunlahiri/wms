#!/bin/bash

# Database initialization script for WMS
# This script will create the database and import the schema

echo "========================================="
echo "WMS Database Initialization"
echo "========================================="
echo ""

# Database credentials
DB_HOST="localhost"
DB_USER="root"
DB_PASS=""
DB_NAME="wms_inventory"
SCHEMA_FILE="database/schema.sql"

# Check if MySQL is running
echo "Checking MySQL connection..."
if ! mysql -h"$DB_HOST" -u"$DB_USER" -e "SELECT 1" > /dev/null 2>&1; then
    echo "❌ Error: Cannot connect to MySQL. Please ensure XAMPP MySQL is running."
    exit 1
fi

echo "✅ MySQL connection successful"
echo ""

# Import schema
echo "Importing database schema..."
if mysql -h"$DB_HOST" -u"$DB_USER" < "$SCHEMA_FILE"; then
    echo "✅ Database schema imported successfully"
else
    echo "❌ Error: Failed to import database schema"
    exit 1
fi

echo ""
echo "========================================="
echo "Database initialization complete!"
echo "========================================="
echo ""
echo "Default login credentials:"
echo "  Username: admin"
echo "  Password: admin123"
echo ""
echo "Access the application at:"
echo "  http://localhost/inventory"
echo ""
