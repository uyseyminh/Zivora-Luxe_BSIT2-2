<?php
require_once 'config/config.php';

echo "<h2>Bag Products</h2>";
$stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY id DESC");
$stmt->bind_param("s", "bags");
$stmt->execute();
$result = $stmt->get_result();
echo "<p>Total: " . $result->num_rows . "</p><ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li>" . htmlspecialchars($row['product_name']) . "</li>";
}
echo "</ul>";

echo "<h2>All Categories Count</h2>";
$result = $conn->query("SELECT category, COUNT(*) as count FROM products GROUP BY category");
echo "<table border='1'><tr><th>Category</th><th>Count</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>" . htmlspecialchars($row['category']) . "</td><td>" . $row['count'] . "</td></tr>";
}
echo "</table>";

$conn->close();
?>

