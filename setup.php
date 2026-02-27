<?php
/**
 * CMS Project Setup Script
 * Run this script once to set up the database
 */

require_once __DIR__ . '/api/includes/config.php';

// Create connection without selecting database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, '', DB_PORT);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "Connected to MySQL server\n";

// Read SQL file
$sqlFile = __DIR__ . '/database/init.sql';
if (!file_exists($sqlFile)) {
    die('SQL file not found: ' . $sqlFile);
}

$sqlContent = file_get_contents($sqlFile);

// Execute multi-query
if ($conn->multi_query($sqlContent)) {
    echo "Database initialized successfully!\n";
    
    // Check if database was created
    $conn->select_db(DB_NAME);
    
    // Verify tables
    $result = $conn->query("SHOW TABLES");
    echo "\nCreated tables:\n";
    while ($row = $result->fetch_row()) {
        echo "- " . $row[0] . "\n";
    }
    
    // Verify default data
    $usersResult = $conn->query("SELECT COUNT(*) as count FROM users");
    $usersRow = $usersResult->fetch_assoc();
    echo "\nDefault users created: " . $usersRow['count'] . "\n";
    
    $deptsResult = $conn->query("SELECT COUNT(*) as count FROM departments");
    $deptsRow = $deptsResult->fetch_assoc();
    echo "Default departments created: " . $deptsRow['count'] . "\n";
    
    echo "\n✓ Setup completed successfully!\n\n";
    echo "Default Credentials:\n";
    echo "- Email: admin@college.edu (Password: admin123)\n";
    echo "- Email: student@college.edu (Password: admin123)\n";
    echo "- Email: teacher@college.edu (Password: admin123)\n";
} else {
    echo "Error executing SQL: " . $conn->error . "\n";
}

$conn->close();
?>
