<?php
session_start();
require_once '../config/config.php';

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Category filter - exact match using category column
$category_map = [
    'bag' => 'bags',
    'wallet' => 'wallets',
    'shoes' => 'shoes',
    'dress' => 'gowns',
    'watch' => 'watches'
];

$category = isset($_GET['category']) ? trim(strtolower($_GET['category'])) : 'all';
$db_category = $category_map[$category] ?? $category;

if ($db_category !== 'all' && isset($category_map[$category])) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY id DESC");
    $stmt->bind_param("s", $db_category);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
    $products = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Products - Zivora Luxe</title>
<style>
/* Global */
html, body {
    height: 100%;
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #e6f3ff, #f0e6ff, #e0f2fe);
    color: #333;
}

.page-wrapper {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.main-content {
    flex: 1;
}

/* Navbar */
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
    font-weight: bold;
    font-size: 1.8em;
    color: #b159d8;
}

.navbar a {
    margin-left: 20px;
    color: #b159d8;
    font-weight: bold;
    text-decoration: none;
    transition: color 0.3s;
}

.navbar a:hover {
    color: #913fbf;
}

/* Content */
.content-wrapper {
    display: flex;
    padding: 30px;
    gap: 30px;
}

.sidebar {
    width: 280px;
    background: rgba(255,255,255,0.95);
    padding: 35px 25px;
    border-radius: 25px;
    box-shadow: 0 15px 50px rgba(0,0,0,0.1);
}

.sidebar h3 {
    color: #b159d8;
    text-align: center;
    margin-bottom: 25px;
    font-size: 1.7em;
}

.sidebar a {
    display: block;
    padding: 18px 24px;
    margin: 12px 0;
    font-size: 1.1em;
    font-weight: bold;
    text-align: center;
    border-radius: 16px;
    text-decoration: none;
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

.sidebar a:hover {
    box-shadow: 0 12px 28px rgba(0,0,0,0.18);
}

.container {
    flex: 1;
}

.container h1 {
    text-align: center;
    color: #b159d8;
    margin-bottom: 40px;
    font-size: 2.5em;
}

.products {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
    padding: 10px 0 30px;
}

.product-card {
    background: rgba(255,255,255,0.95);
    border-radius: 20px;
    width: 280px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    text-align: center;
    padding: 25px;
    transition: all 0.3s;
}

.product-card:hover {
    box-shadow: 0 25px 50px rgba(0,0,0,0.15);
    transform: translateY(-5px);
}

.product-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 16px;
    margin-bottom: 16px;
}

.product-card h3 {
    font-size: 1.3em;
    color: #b159d8;
    margin: 16px 0 8px;
}

.product-card .price {
    font-size: 1.5em;
    font-weight: bold;
    color: #059669;
    margin-bottom: 20px;
}

.product-card a {
    display: inline-block;
    padding: 14px 28px;
    background: linear-gradient(45deg, #b159d8, #8b3fd6);
    color: white;
    border-radius: 30px;
    font-weight: bold;
    font-size: 1em;
    text-decoration: none;
    transition: all 0.3s;
    box-shadow: 0 10px 25px rgba(177,89,216,0.3);
}

.product-card a:hover {
    box-shadow: 0 15px 35px rgba(177,89,216,0.45);
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 768px) {
    .content-wrapper {
        flex-direction: column;
    }
    .sidebar {
        width: 100%;
    }
    .navbar {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
    .container h1 {
        font-size: 2em;
    }
    .products {
        gap: 20px;
    }
}
</style>
</head>
<body>
<div class="page-wrapper">
    <nav class="navbar">
        <div class="logo">Zivora Luxe</div>
        <div>
            <a href="../index.php">🏠 Home</a>
            <a href="index.php">🛍️ Products</a>
            <a href="../cart/index.php">🛒 Cart</a>
            <a href="../orders/my_orders.php">📋 Orders</a>
            <a href="../auth/logout.php">🚪 Logout</a>
        </div>
    </nav>

    <main class="main-content">
        <div class="content-wrapper">
            <aside class="sidebar">
                <h3>🛍️ Shop by Category</h3>
                <a href="?category=all" style="background: linear-gradient(45deg, #b159d8, #8b3fd6); color: white;">All Products</a>
                <a href="?category=bag" style="background: linear-gradient(45deg, #667eea, #764ba2); color: white;">👜 Bags</a>
                <a href="?category=wallet" style="background: linear-gradient(45deg, #f093fb, #f5576c); color: white;">💳 Wallets</a>
                <a href="?category=shoes" style="background: linear-gradient(45deg, #43e97b, #38f9d7); color: white;">👠 Shoes</a>
                <a href="?category=dress" style="background: linear-gradient(45deg, #fa709a, #fee140); color: white;">👗 Gowns</a>
                <a href="?category=watch" style="background: linear-gradient(45deg, #ff6b6b, #ffd93d); color: white;">⌚ Watches</a>
            </aside>

            <div class="container">
                <h1>✨ Luxury Collection (<?php echo count($products); ?>)</h1>
                <div class="products">
                    <?php if (empty($products)): ?>
                        <div style="text-align:center; padding:60px; color:#6b7280;">
                            <h2>No products found</h2>
                            <p>Try another category or check back later!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                        <div class="product-card">
                            <img src="../uploads/products/<?php echo htmlspecialchars($p['product_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($p['product_name']); ?>" 
                                 class="product-image"
                                 onerror="this.src='https://via.placeholder.com/280x220/ f3f4f6/9ca3af?text=No+Image';">
                            <h3><?php echo htmlspecialchars($p['product_name']); ?></h3>
                            <div class="price">₱<?php echo number_format($p['product_price'], 2); ?></div>
                            <a href="details.php?id=<?php echo $p['id']; ?>">View Details →</a>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
