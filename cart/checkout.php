<?php
session_start();
require_once '../config/config.php';

// Only logged-in users can checkout
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Cart must not be empty
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

// Fetch products in cart
$ids_str = implode(',', array_map(function($id) use ($conn) { return $conn->real_escape_string($id); }, array_keys($_SESSION['cart'])));
if ($ids_str) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($ids_str)");
    $stmt->execute();
    $cart_products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $cart_products = [];
}

// Calculate total
$total = 0;
foreach ($cart_products as $p) {
    $qty = $_SESSION['cart'][$p['id']];
    $total += $p['product_price'] * $qty;
}

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Place order
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $message = 'Invalid request';
    } else {
        $user_id = $_SESSION['user_id'];
        // Insert into orders table
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total) VALUES (?,?)");
        $stmt->bind_param("sd", $user_id, $total);
        if ($stmt->execute()) {
            $order_id = $conn->insert_id;
            
            // Optional: insert order items (skipped - table missing)
            // foreach ($cart_products as $p) {
            //     $qty = $_SESSION['cart'][$p['id']];
            //     $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
            //     $stmt2->bind_param("iiid", $order_id, $p['id'], $qty, $p['product_price']);
            //     $stmt2->execute();
            //     $stmt2->close();
            // }
            $stmt->close();
            
            // Clear cart
            $_SESSION['cart'] = [];
            $message = "🎉 Order #$order_id placed successfully! Thank you for shopping with Zivora Luxe.";
        } else {
            $message = "Error placing order. Please try again.";
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Zivora Luxe</title>
    <link rel="stylesheet" href="../assets/css/images/style.css">
    <style>
        body { 
            background: linear-gradient(135deg, #e6f3ff, #f0e6ff, #e0f2fe);
            font-family: Arial, sans-serif; 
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
            color: #b159d8;
            font-weight: bold;
            text-decoration: none;
        }
        .container {
            flex: 1;
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .checkout-container {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        .success-message {
            background: linear-gradient(45deg, #43e97b, #38f9d7);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            font-size: 1.3em;
            margin-bottom: 30px;
        }
        .order-summary {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        table th, table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        table th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        .total {
            font-size: 1.5em;
            font-weight: bold;
            color: #b159d8;
            text-align: right;
            margin-top: 20px;
            padding: 20px;
            background: #f8f4ff;
            border-radius: 10px;
        }
        .place-order-btn {
            width: 100%;
            padding: 20px;
            background: linear-gradient(45deg, #b159d8, #913fbf);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 1.4em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        .place-order-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(177,89,216,0.4);
        }
        .back-btn {
            display: inline-block;
            padding: 15px 30px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            margin-top: 20px;
        }
        footer {
            text-align: center;
            padding: 30px;
            background: rgba(177,89,216,0.1);
            color: #666;
            margin-top: auto;
        }
    </style>
</head>
<body>
<div class="page-wrapper">
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">Zivora Luxe</div>
        <div>
            <a href="../index.php">Home</a>
            <a href="../products/index.php">Products</a>
            <a href="index.php">Cart</a>
        </div>
    </nav>

    <main class="container">
        <div class="checkout-container">
            <?php if ($message): ?>
                <div class="success-message">
                    <h2>✅ Order Successful!</h2>
                    <p><?php echo $message; ?></p>
                    <a href="../index.php" class="back-btn">Continue Shopping</a>
                </div>
            <?php else: ?>
                <h1 style="color: #b159d8; text-align: center; margin-bottom: 10px;">🛒 Checkout</h1>
                <p style="text-align: center; color: #666; margin-bottom: 40px;">Review your order and complete purchase</p>
                
                <div class="order-summary">
                    <h3 style="color: #b159d8;">Order Summary</h3>
                    <table>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                        <?php foreach ($cart_products as $p): 
                            $qty = $_SESSION['cart'][$p['id']];
                            $subtotal = $p['product_price'] * $qty;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['product_name']); ?></td>
                            <td>₱<?php echo number_format($p['product_price'],2); ?></td>
                            <td><?php echo $qty; ?></td>
                            <td>₱<?php echo number_format($subtotal,2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                    <div class="total">
                        Order Total: <strong>₱<?php echo number_format($total,2); ?></strong>
                    </div>
                </div>
                
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <button type="submit" class="place-order-btn">✨ Place Secure Order</button>
                </form>

                
                <a href="index.php" class="back-btn">← Back to Cart</a>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        © 2024 Zivora Luxe. All rights reserved.
    </footer>
</div>
</body>
</html>
