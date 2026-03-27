<?php
session_start();
require_once '../config/config.php';

// Get product ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$product_id = intval($_GET['id']);

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = max(1, intval($_POST['quantity']));
    $_SESSION['cart'][$product_id] = $quantity;
    $message = "✅ Added to cart!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['product_name']); ?> - Zivora Luxe</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e6f3ff, #f0e6ff);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255,255,255,0.95);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #b159d8, #8b3fd6);
            color: white;
            padding: 20px 30px;
        }
        .nav-link { 
            color: white; 
            text-decoration: none; 
            font-weight: 500;
        }
        .content {
            padding: 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        .product-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .product-info h1 {
            color: #1f2937;
            margin-bottom: 16px;
            font-size: 2.5em;
        }
        .product-price {
            font-size: 2.2em;
            font-weight: 700;
            color: #059669;
            margin-bottom: 24px;
        }
        .product-description {
            color: #6b7280;
            line-height: 1.7;
            margin-bottom: 32px;
            font-size: 1.1em;
        }
        .quantity-group {
            margin-bottom: 24px;
        }
        .quantity-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
        }
        .quantity-group input {
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 18px;
            width: 100px;
        }
        .add-to-cart-btn {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
            padding: 20px 40px;
            border-radius: 16px;
            font-size: 1.2em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 10px 25px rgba(16,185,129,0.3);
        }
        .add-to-cart-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(16,185,129,0.4);
        }
        .message {
            padding: 16px 24px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-weight: 500;
            text-align: center;
        }
        .success { background: #d1fae5; color: #065f46; border: 1px solid #10b981; }
        @media (max-width: 768px) {
            .content { 
                grid-template-columns: 1fr; 
                padding: 20px;
                gap: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="index.php" class="nav-link">← Back to Products</a>
        </div>
        
        <div class="content">
            <?php if ($message): ?>
                <div class="message success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <img src="../uploads/products/<?php echo htmlspecialchars($product['product_image']); ?>" 
                 alt="<?php echo htmlspecialchars($product['product_name']); ?>" 
                 class="product-image"
                 onerror="this.src='https://via.placeholder.com/500x500/f3f4f6/9ca3af?text=No+Image';">
            
            <div class="product-info">
                <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>
                <div class="product-price">₱<?php echo number_format($product['product_price'], 2); ?></div>
                
                <?php if (!empty($product['description'])): ?>
                    <div class="product-description">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </div>
                <?php endif; ?>
                
                <form method="post">
                    <div class="quantity-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                        🛒 Add to Cart
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

