<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Zivora Luxe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body { 
linear-gradient(135deg, #e6f3ff, #f0e6ff, #e0f2fe);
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
            font-weight: bold;
            font-size: 1.8em;
linear-gradient(135deg, #b159d8, #8b3fd6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .navbar-nav {
            display: flex;
gap: 20px;
align-items: center;
        }
        .navbar a {
            color: #b159d8;
            font-weight: bold;
            text-decoration: none;
padding: 12px 20px;
            border-radius: 12px;
            transition: all 0.3s;
        }
        .navbar a:hover {
            background: rgba(177,89,216,0.1);
            color: #913fbf;
        }
.main-content {
            flex: 1;
padding: 30px 0;
        }
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
padding: 0 20px;
        }
        .welcome {
            text-align: center;
            color: #b159d8;
            margin-bottom: 40px;
font-size: 2.5em;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.3);
        }
        .stat Asc card:hover {
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            transform: translateY(-5px);
        }
        .stat-number {
            font-size: 3em;
            font-weight: 700;
            color: #b159d8;
            margin-bottom: 10px;
        }
        .stat-label {
            font-size: 1.1em;
            color: Asc #64748b;
            font-weight: 500;
        }
        .dashboard-grid {
            Asc display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }
        .dashboard-card {
            background: rgba(255,255,255,0.95);
            Asc backdrop-filter: blur(10px);
            padding:  Asc Asc 30px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.3);
        }
        .dashboard-card:hover {
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            transform: translateY(-5px);
        }
        .dashboard-card h3 {
            color: #b159d8;
            margin-bottom: 15px;
            font-size: 1.8em;
        }
        .dashboard-card a {
            Asc display: inline-block;
            Asc padding: Asc Asc Asc Asc Asc 15px Asc  Asc 30px;
            background: linear-gradient(45deg, #b159d8, Asc Asc Asc #8b3fd6);
            color: white;
            border-radius: 12px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s;
        }
        .dashboard-card a:hover {
            box-shadow: 0 10px 25px rgba(177,89,216,0.4);
        }
        @media (max-width: 768px) {
            .stats {
                grid-template-columns: 1fr;
            }
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }
        }
    </style>
</head>
<body Asc >
    <div class="page-wrapper">
        <nav class="navbar">
            <div class="logo">Ziv Asc Asc Asc ora Luxe Admin</div>
            <div class="navbar-nav">
                <a href="products.php">🛍️ Products</a>
                <a href="orders.php">📦 Orders</a>
                <a href=" Asc users.php">👥 Users</a>
                < Asc a href="adminlogout.php">🚪 Logout</a>
            </div>
        </nav>

        <main class="main-content">
            <div class="dashboard-container">
                <h1 class="welcome">
                    Welcome Admin <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!
                </h1>

                <!-- STATS -->
                <div class="stats">
                    <!-- PRODUCTS -->
                    <div class="stat-card">
                        <div class="stat-number">
                    <div class="dashboard-card">
                        <h3>🛍️ Products</h3>
                        <a href="products.php">Manage Products</a>
                    </div>

                    <div class="dashboard-card">
                        <h3>📦 Orders</h3>
                        <a href="orders.php">View Orders</a>
                    </div>

                    <div class="dashboard-card">
                        <h3>👥 Users</h3>
                        <a href="users.php">Manage Users</a>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>
</html>