<?php
session_start();
require_once '../config/config.php';

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Redirect if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}

$message = '';
$error = '';

// Handle add product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = 'Invalid request';
    } else {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $image = $_FILES['image'];

        // Validation
        if (empty($name) || strlen($name) > 100) {
            $error = 'Invalid product name';
        } elseif ($price <= 0) {
            $error = 'Invalid price';
        } elseif (empty($image['name'])) {
            $error = 'Please select an image';
        } else {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $max_size = 5 * 1024 * 1024;
            $file_type = mime_content_type($image['tmp_name']);
            
            if ($image['size'] > $max_size || !in_array($file_type, $allowed_types)) {
                $error = 'Invalid image file';
            } else {
                // Create uploads dir if not exists
                $upload_dir = '../uploads/products/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $image_ext = pathinfo($image['name'], PATHINFO_EXTENSION);
                $image_name = uniqid() . '.' . $image_ext;
                $target_path = $upload_dir . $image_name;
                
                if (move_uploaded_file($image['tmp_name'], $target_path)) {
                    $category = trim($_POST['category']);
                    $stmt = $conn->prepare("INSERT INTO products (product_name, description, product_price, product_image, category) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssdss", $name, $description, $price, $image_name, $category);
                    if ($stmt->execute()) {
                        $message = 'Product added successfully!';
                        $_POST = array(); // Clear form
                    } else {
                        $error = 'Failed to add product';
                    }
                } else {
                    $error = 'Image upload failed';
                }
            }
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("SELECT product_image FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($product = $result->fetch_assoc()) {
        $image_path = '../uploads/products/' . $product['product_image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: products.php");
    exit;
}

// Fetch products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Zivora Luxe Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: linear-gradient(135deg, #e6f3ff, #f0e6ff, #e0f2fe);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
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
            font-size: 1.6em;
            font-weight: 700;
            background: linear-gradient(135deg, #b159d8, #8b3fd6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .navbar-nav {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #b159d8 !important;
            font-weight: 600;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 12px;
            transition: all 0.3s;
            white-space: nowrap;
        }
        .nav-link:hover {
            background: rgba(177, 89, 216, 0.1);
            color: #913fbf !important;
        }
        .main-content {
            flex: 1;
            padding: 30px 0;
        }
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .message { 
            padding: 16px 24px; 
            border-radius: 12px; 
            margin-bottom: 24px; 
            font-weight: 500;
            text-align: center;
        }
        .success { 
            background: #d1fae5; 
            color: #065f46; 
            border-left: 4px solid #10b981; 
        }
        .error { 
            background: #fee2e2; 
            color: #dc2626; 
            border-left: 4px solid #ef4444; 
        }
        .section {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 32px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            border: 1px solid rgba(255,255,255,0.3);
        }
        .section h2 {
            color: #1f2937;
            margin-bottom: 24px;
            font-size: 1.8em;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }
        .form-group { 
            margin-bottom: 0;
        }
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: #374151;
            font-size: 0.95em;
        }
        .form-group input, .form-group textarea, .form-group select { 
            width: 100%; 
            padding: 14px 16px; 
            border: 2px solid #e5e7eb; 
            border-radius: 12px; 
            font-size: 16px; 
            transition: all 0.2s;
            font-family: inherit;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #b159d8;
            box-shadow: 0 0 0 3px rgba(177,89,216,0.1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #b159d8, #8b3fd6);
            color: white;
            border: none;
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary:hover { 
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(177,89,216,0.4);
        }
        .products-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            font-size: 14px;
        }
        .products-table th {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            padding: 20px 16px;
            text-align: left;
            font-weight: 600;
            color: #475569;
            border-bottom: 2px solid #e2e8f0;
        }
        .products-table td {
            padding: 20px 16px;
            border-bottom: 1px solid #f1f5f9;
        }
        .products-table tr:hover {
            background: #f8fafc;
        }
        .product-image-small {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
        }
        .price-badge {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
        }
        .delete-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .delete-btn:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }
        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }
        .no-data svg {
            width: 80px;
            height: 80px;
            opacity: 0.5;
            margin-bottom: 16px;
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .products-table {
                font-size: 13px;
            }
            .products-table th, .products-table td {
                padding: 12px 8px;
            }
            .navbar {
                flex-direction: column;
                gap: 10px;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <nav class="navbar">
            <div class="logo">🛠️ Zivora Luxe Admin</div>
            <div class="navbar-nav">
                <a href="index.php" class="nav-link">📊 Dashboard</a>
                <a href="products.php" class="nav-link">🛍️ Products</a>
                <a href="orders.php" class="nav-link">📦 Orders</a>
                <a href="users.php" class="nav-link">👥 Users</a>
                <a href="adminlogout.php" class="nav-link">🚪 Logout</a>
            </div>
        </nav>
        
        <main class="main-content">
            <div class="dashboard-container">
                <?php if ($message): ?>
                    <div class="message success"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="section">
                    <h2>➕ Add New Product</h2>
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Product Name *</label>
                                <input type="text" name="name" placeholder="e.g. Luxury Leather Bag" required maxlength="100">
                            </div>
                            <div class="form-group">
                                <label>Category *</label>
                                <select name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="bags">👜 Bags</option>
                                    <option value="wallets">💳 Wallets</option>
                                    <option value="shoes">👠 Shoes</option>
                                    <option value="gowns">👗 Gowns</option>
                                    <option value="watches">⌚ Watches</option>
                                    <option value="other">➕ Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Price (₱) *</label>
                                <input type="number" name="price" step="0.01" min="0.01" placeholder="999.99" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" rows="3" placeholder="Enter product description (optional)..."></textarea>
                            </div>
                            <div class="form-group">
                                <label>Product Image *</label>
                                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required>
                                <small style="color: #6b7280;">Max 5MB. JPG, PNG, WebP</small>
                            </div>
                        </div>
                        <button type="submit" name="add_product" class="btn-primary">➕ Add Product</button>
                    </form>
                </div>

                <div class="section">
                    <h2>📋 Product List (<?php echo count($products); ?>)</h2>
                    <?php if (empty($products)): ?>
                        <div class="no-data">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2 2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.586a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <h3>No Products Yet</h3>
                            <p>Add your first product using the form above</p>
                        </div>
                    <?php else: ?>
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>Preview</th>
                                <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Description</th>
                                    <th>Added</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                <tr>
                                    <td>
                                        <img src="../uploads/products/<?php echo htmlspecialchars($product['product_image']); ?>" 
                                             alt="<?php echo htmlspecialchars($product['product_name']); ?>" 
                                             class="product-image-small"
                                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik0zMCAzMEwyNCAyNEwyNCAxNkwzMCAxMkwzNiAxNkwzNiAyNEwyOCAyNEwzMCAzMFoiIHN0cm9rZT0iIzkzQTNBQyIg c3Ryb2tlLXdpZHRoPSIyIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPC9zdmc+'">
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($product['product_name']); ?></div>
                                    </td>
                                    <td>
                                        <?php 
                                        $cat_badges = [
                                            'bags' => '👜 Bags',
                                            'wallets' => '💳 Wallets',
                                            'shoes' => '👠 Shoes',
                                            'gowns' => '👗 Gowns',
                                            'watches' => '⌚ Watches',
                                            'other' => '➕ Other'
                                        ];
                                        $badge = $cat_badges[$product['category']] ?? $product['category'] ?? 'Uncategorized';
                                        echo '<span style="background: #e5e7eb; color: #374151; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">' . htmlspecialchars($badge) . '</span>';
                                        ?>
                                    </td>
                                    <td><span class="price-badge">₱<?php echo number_format($product['product_price'], 2); ?></span></td>
                                    <td>
                                        <?php if (!empty($product['description'])): ?>
                                            <div style="color: #64748b; font-size: 13px; max-width: 200px;">
                                                <?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?><?php echo strlen($product['description']) > 80 ? '...' : ''; ?>
                                            </div>
                                        <?php else: ?>
                                            <span style="color: #94a3b8; font-style: italic;">No description</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="color: #64748b;">
                                        <?php echo date('M j, Y', strtotime($product['created_at'])); ?>
                                    </td>
                                    <td>
                                        <a href="?delete=<?php echo $product['id']; ?>" 
                                           class="delete-btn" 
                                           onclick="return confirm('Delete "<?php echo htmlspecialchars($product['product_name']); ?>"? This cannot be undone!');">
                                           🗑️ Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
