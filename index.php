<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zivora Luxe - Online Luxury Store</title>
    <link rel="stylesheet" href="assets/css/images/style.css">
    <style>
        .welcome-hero {
            background: linear-gradient(135deg, #b159d8, #8b3fd6, #667eea);
            color: white;
            text-align: center;
            padding: 100px 20px;
            margin-bottom: 50px;
        }
        .welcome-hero h1 {
            font-size: 3.5em;
            margin-bottom: 20px;
        }
        .welcome-hero p {
            font-size: 1.4em;
            opacity: 0.95;
        }
        .quick-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin: 50px 0;
        }
        .quick-link {
            background: white;
            padding: 30px;
            border-radius: 20px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            transition: all 0.3s;
            min-width: 200px;
            text-align: center;
        }
        .quick-link:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }
        .quick-link i {
            font-size: 3em;
            margin-bottom: 15px;
            display: block;
        }
        @media (max-width: 768px) {
            .quick-links {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="welcome-hero">
        <h1>✨ Welcome to Zivora Luxe</h1>
        <p>Discover the finest luxury fashion at your fingertips</p>
    </div>

    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div class="quick-links">
            <a href="products/index.php" class="quick-link">
                <span style="font-size: 4em;">🛍️</span>
                <div>Shop Products</div>
            </a>
            <a href="admin/index.php" class="quick-link">
                <span style="font-size: 4em;">⚙️</span>
                <div>Admin Panel</div>
            </a>
            <a href="cart/index.php" class="quick-link">
                <span style="font-size: 4em;">🛒</span>
                <div>My Cart</div>
            </a>
            <a href="orders/my_orders.php" class="quick-link">
                <span style="font-size: 4em;">📋</span>
                <div>My Orders</div>
            </a>
        </div>
    </div>
</body>
</html>


