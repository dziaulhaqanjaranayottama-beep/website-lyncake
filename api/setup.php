<?php
/**
 * Database Setup & Migration Script
 * Run this script once to setup the database
 * Usage: php setup.php
 */

// Configuration
$host = 'localhost';
$user = 'root';
$password = ''; // Change if needed
$dbname = 'lyncakes_db';

// Create connection
$conn = new mysqli($host, $user, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully to MySQL\n";

// Read and execute SQL file
$sql_file = __DIR__ . '/database_setup.sql';

if (!file_exists($sql_file)) {
    die("SQL file not found: $sql_file");
}

$sql = file_get_contents($sql_file);

// Split by semicolon and execute each query
$queries = array_filter(array_map('trim', explode(';', $sql)));

foreach ($queries as $query) {
    if (empty($query)) continue;
    
    if ($conn->multi_query($query)) {
        // Clear any result sets
        while ($conn->next_result()) {
            if ($result = $conn->store_result()) {
                $result->free();
            }
        }
        echo "✓ Query executed\n";
    } else {
        echo "✗ Query failed: " . $conn->error . "\n";
    }
}

echo "\n✓ Database setup completed successfully!\n";
echo "\nDemo Admin Account:\n";
echo "Email: admin@lyncakes.com\n";
echo "Password: admin123\n";

$conn->close();
?>
