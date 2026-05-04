<?php
session_start();
require_once '../config/config.php';

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Remove item from cart
if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    if ($id > 0) {
        unset($_SESSION['cart'][$id]);
    }
    header("Location: index.php");
    exit;
}

// Update quantities
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    if (isset($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $id => $qty) {
            $id = intval($id);
            $qty = intval($qty);
            if ($id > 0 && $qty > 0) {
                $_SESSION['cart'][$id] = $qty;
            } elseif ($id > 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
    }
    header("Location: index.php");
    exit;
}

// Fetch product details if cart is not empty
$cart_products = [];
if (!empty($_SESSION['cart'])) {
$ids_str = implode(',', array_map(function($id) use ($conn) { return $conn->real_escape_string($id); }, array_keys($_SESSION['cart'])));
    if ($ids_str) {
        $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($ids_str)");
        $stmt->execute();
        $cart_products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $cart_products = [];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart - Zivora Luxe</title>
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
        .main-content {
            flex: 1;
            padding: 30px 0;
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
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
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
            border: none;
            cursor: pointer;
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
            font-weight: bold;
        }
        table td {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        table tr:hover {
            background: #f8f4ff;
        }
        .qty-input {
            width: 80px;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-weight: bold;
            text-align: center;
        }
        .remove-btn {
            color: #e74c3c;
            font-weight: bold;
            padding: 8px 15px;
            background: white;
            border: 2px solid #e74c3c;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .remove-btn:hover {
            background: #e74c3c;
            color: white;
        }
        .total-row {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            font-size: 1.3em;
        }
        .empty-cart {
            text-align: center;
            padding: 80px;
            color: #666;
            font-size: 1.5em;
        }
        .empty-cart .btn {
            margin-top: 20px;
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
            table {
                font-size: 0.9em;
            }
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
            <a href="index.php">Cart (<?php echo count($_SESSION['cart']); ?>)</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="../auth/logout.php">Logout</a>

            <?php else: ?>
                <a href="../auth/login.php">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <h1 style="text-align: center; color: #b159d8; margin-bottom: 10px;">🛒 Your Shopping Cart</h1>

            <?php if (empty($cart_products)): ?>
                <div class="empty-cart">
                    <p>Your cart is empty 😔</p>
                    <a href="../products/index.php" class="btn">Start Shopping</a>
                </div>
            <?php else: ?>
                <div class="top-buttons">
                    <a href="../products/index.php" class="btn btn-secondary">Continue Shopping</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="checkout.php" class="btn">Proceed to Checkout</a>
                    <?php else: ?>
                        <a href="../auth/login.php" class="btn">Login to Checkout</a>
                    <?php endif; ?>
                </div>

                <form id="cart-form" method="post">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total = 0; ?>
                            <?php foreach ($cart_products as $p): 
                                $qty = $_SESSION['cart'][$p['id']];
                                $subtotal = $p['product_price'] * $qty;
                                $total += $subtotal;
                            ?>
                            <tr>
                                <td style="text-align: left;">
                                    <strong><?php echo htmlspecialchars($p['product_name']); ?></strong>
                                </td>
                                <td>₱<?php echo number_format($p['product_price'], 2); ?></td>
                                <td>
                                    <input type="number" class="qty-input" name="quantities[<?php echo $p['id']; ?>]" value="<?php echo $qty; ?>" min="1">
                                </td>
                                <td>₱<?php echo number_format($subtotal, 2); ?></td>
                                <td>
                                    <a href="?remove=<?php echo $p['id']; ?>" class="remove-btn" onclick="return confirm('Remove this item?')">Remove</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <tr class="total-row">
                                <td colspan="3" style="text-align: right; font-size: 1.2em;"><strong>Total:</strong></td>
                                <td colspan="2" style="font-size: 1.2em;">₱<?php echo number_format($total, 2); ?></td>
                            </tr>
                        </tbody>
                    </table>
                    <div style="text-align: center;">
                        <button type="submit" name="update" class="btn" style="width: 200px;">Update Cart</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>

    </div>
</body>
</html>

