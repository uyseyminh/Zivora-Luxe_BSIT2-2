<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Get current user ID
$user_id = $_SESSION['user_id'];

// Fetch all orders for this user
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders - Zivora Luxe</title>
    <style>
body { 
    background: linear-gradient(135deg, #e6f3ff, #f0e6ff, #e0f2fe); 
    font-family: Arial, sans-serif; 
    margin: 0;
}
.page-wrapper {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
.navbar {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}
.navbar .logo {
    font-size: 1.8em; 
    font-weight: bold; 
    color: #b159d8; 
}
.navbar a {
    margin-left: 20px;
    text-decoration: none;
    font-weight: bold;
    color: #b159d8;
}
.navbar a:hover {
    color: #913fbf;
}
.main-content {
    flex: 1;
    padding: 30px 0;
}
.container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 20px;
}
h1 {
    text-align: center;
    color: #b159d8;
    margin-bottom: 30px;
}
.top-buttons {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}
.btn {
    padding: 15px 30px;
    background: linear-gradient(45deg, #b159d8, #8b3fd6);
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: bold;
    font-size: 1.1em;
    transition: all 0.3s;
}
.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(177,89,216,0.4);
}
.btn-secondary {
    background: linear-gradient(45deg, #667eea, #764ba2);
}
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}
table th {
    background: linear-gradient(45deg, #b159d8, #8b3fd6);
    color: white;
    padding: 20px;
    text-align: center;
}
table td {
    padding: 20px;
    text-align: center;
    border-bottom: 1px solid #eee;
}
table tr:hover {
    background: #f8f4ff;
}
.empty-orders {
    text-align: center;
    padding: 80px;
    color: #666;
    font-size: 1.5em;
}
footer {
    text-align: center;
    padding: 30px;
    background: rgba(177,89,216,0.1);
    color: #666;
    margin-top: auto;
}
@media (max-width: 768px) {
    .top-buttons {
        flex-direction: column;
    }
    .btn {
        width: 100%;
    }
}
    </style>
</head>
<body>
<div class="page-wrapper">
    <nav class="navbar">
        <div class="logo">Zivora Luxe</div>
        <div>
            <a href="../index.php">Home</a>
            <a href="../products/index.php">Products</a>
            <a href="../cart/index.php">Cart</a>
            <a href="my_orders.php">Orders</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </nav>
    <main class="main-content">
        <div class="container">
            <h1>My Orders</h1>
            <div class="top-buttons">
                <a href="../index.php" class="btn btn-secondary">← Back to Home</a>
            </div>
            <?php if (empty($orders)): ?>
                <div class="empty-orders">
                    <p>You have no orders yet. <a href="../products/index.php">Start shopping!</a></p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Total</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo htmlspecialchars($order['id']); ?></strong></td>
                            <td>₱<?php echo number_format($order['total'], 2); ?></td>
                            <td><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
    </div>
</body>
</html>

