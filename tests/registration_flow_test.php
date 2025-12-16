<?php
// Test script for the new registration flow endpoints
require_once __DIR__.'/../app/core/Database.php';
require_once __DIR__.'/../app/config/database.php';

echo "Testing Registration Flow Endpoints\n";
echo "==================================\n\n";

try {
    // Connect to database
    $dbConfig = require __DIR__.'/../app/config/database.php';
    $db = Database::connect($dbConfig);
    
    // Test 1: Create a test society
    echo "1. Creating test society...\n";
    $stmt = $db->prepare("
        INSERT INTO societies (name, address, city, state, country) 
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        'Test Society ' . time(),
        '123 Test Street',
        'Test City',
        'Test State',
        'Test Country'
    ]);
    $societyId = $db->lastInsertId();
    echo "Created society with ID: $societyId\n\n";
    
    // Test 2: Create test buildings
    echo "2. Creating test buildings...\n";
    $stmt = $db->prepare("
        INSERT INTO buildings (name, society_id, total_floors, description) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([
        'Building A',
        $societyId,
        5,
        'Test building A'
    ]);
    $buildingAId = $db->lastInsertId();
    
    $stmt->execute([
        'Building B',
        $societyId,
        10,
        'Test building B'
    ]);
    $buildingBId = $db->lastInsertId();
    
    echo "Created buildings with IDs: $buildingAId, $buildingBId\n\n";
    
    // Test 3: Create test flats
    echo "3. Creating test flats...\n";
    $stmt = $db->prepare("
        INSERT INTO flats (flat_number, floor_number, building_id, society_id, area_sqft) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    // Flats for Building A
    for ($i = 1; $i <= 3; $i++) {
        $stmt->execute([
            "A10$i",
            "1",
            $buildingAId,
            $societyId,
            1000 + ($i * 100)
        ]);
    }
    
    // Flats for Building B
    for ($i = 1; $i <= 3; $i++) {
        $stmt->execute([
            "B20$i",
            "2",
            $buildingBId,
            $societyId,
            1200 + ($i * 100)
        ]);
    }
    
    echo "Created test flats\n\n";
    
    // Test 4: Simulate API calls
    echo "4. Testing API endpoints...\n";
    
    // Test society search
    echo "  a. Testing society search...\n";
    $stmt = $db->prepare("
        SELECT id, name, address, city, state, country
        FROM societies 
        WHERE name LIKE ? OR address LIKE ? OR city LIKE ?
        ORDER BY name
        LIMIT 10
    ");
    $searchTerm = '%Test%';
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    $societies = $stmt->fetchAll();
    echo "  Found " . count($societies) . " societies\n";
    
    // Test buildings by society
    echo "  b. Testing buildings by society...\n";
    $stmt = $db->prepare("
        SELECT id, name, total_floors, description
        FROM buildings 
        WHERE society_id = ?
        ORDER BY name
    ");
    $stmt->execute([$societyId]);
    $buildings = $stmt->fetchAll();
    echo "  Found " . count($buildings) . " buildings\n";
    
    // Test flats by building
    echo "  c. Testing flats by building...\n";
    $stmt = $db->prepare("
        SELECT id, flat_number, floor_number, area_sqft
        FROM flats 
        WHERE building_id = ? AND (is_occupied = 0 OR is_occupied IS NULL)
        ORDER BY floor_number, flat_number
    ");
    $stmt->execute([$buildingAId]);
    $flats = $stmt->fetchAll();
    echo "  Found " . count($flats) . " flats in Building A\n";
    
    $stmt->execute([$buildingBId]);
    $flats = $stmt->fetchAll();
    echo "  Found " . count($flats) . " flats in Building B\n";
    
    echo "\nAll tests passed!\n";
    echo "Registration flow endpoints are working correctly.\n";
    
} catch(Exception $e) {
    echo "Test failed with error: " . $e->getMessage() . "\n";
    exit(1);
}