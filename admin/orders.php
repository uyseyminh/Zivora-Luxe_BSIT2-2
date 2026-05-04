<?php
session_start();
require_once '../config/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

// Fetch orders with user and product info
$sql = "
    SELECT 
        o.id, o.user_id, o.product_id, o.quantity, o.total, o.price, o.created_at, 
        u.name AS username, 
        p.product_name AS product_name
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN products p ON o.product_id = p.id
    ORDER BY o.created_at DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orders - Admin Dashboard</title>
<style>
    body { font-family: 'Inter', sans-serif; background:#f3f4f6; margin:0; padding:0; }
    .container { padding:20px; max-width:1000px; margin:auto; }
    h2 { color:#1f2937; margin-bottom:20px; }
    table { width:100%; border-collapse: collapse; background:#fff; border-radius:10px; overflow:hidden; }
    th, td { padding:12px 15px; border-bottom:1px solid #e5e7eb; text-align:left; }
    th { background:#4f46e5; color:#fff; }
    tr:hover { background:#f1f5f9; }
</style>
</head>
<body>
<div class="container">
    <h2>Orders</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";
                echo "<td>" . htmlspecialchars($row['price']) . "</td>";
                echo "<td>" . htmlspecialchars($row['total']) . "</td>";
                echo "<td>" . htmlspecialchars($row['created_at']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo '<tr><td colspan="7">No orders found.</td></tr>';
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>