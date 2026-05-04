<?php
// Setup script - Run once to create DB and import schema

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "zivoraonlinesellingweb";

echo "Creating database...\n";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create DB
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "Database '$dbname' created or exists.\n";
} else {
    echo "Error creating database: " . $conn->error . "\n";
}

// Select DB
$conn->select_db($dbname);

// Import schema
$schema = file_get_contents('database.sql');
if ($schema && $conn->multi_query($schema)) {
    echo "Schema imported successfully.\n";
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->next_result());
} else {
    echo "Error importing schema: " . $conn->error . "\n";
}

$conn->close();
echo "Setup complete! Web should run now.\n";
?>

