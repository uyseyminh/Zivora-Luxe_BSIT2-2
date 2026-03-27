<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'config/config.php';

// Test if tables exist
$tables = ['users', 'admins', 'products', 'orders'];

echo "<h2>Database Connection Test</h2>";
echo "<p>Database: zivoraonlinesellingweb</p>";

foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
        $count = $stmt->fetchColumn();
        echo "<p>✓ Table '$table' exists with $count records</p>";
    } catch (PDOException $e) {
        echo "<p>✗ Table '$table' does not exist: " . $e->getMessage() . "</p>";
    }
}

echo "<p>Database connected successfully!</p>";
