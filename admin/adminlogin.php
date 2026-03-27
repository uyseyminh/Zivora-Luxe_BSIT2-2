<?php
session_start();
require_once '../config/config.php';
$message = "";

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $message = 'Invalid request';
    } else {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        if ($stmt = $conn->prepare("SELECT * FROM admins WHERE username=?")) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = htmlspecialchars($admin['username']);
                header("Location: index.php");
                exit;
            } else {
                $message = "Invalid admin credentials.";
            }

            $stmt->close();
        } else {
            $message = "Database error: could not prepare statement.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Zivora Luxe</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    body { 
        background: #ca96cf; 
        font-family: 'Inter', sans-serif;
        display: flex; justify-content: center; align-items: center; height: 100vh;
        margin:0; padding:0;
    }
    .login-container {
        background: #e6a8fa;
        padding: 50px 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(143, 162, 226, 0.1);
        width: 100%; max-width: 400px;
    }
    h2 { text-align:center; margin-bottom: 10px; color:#1f2937; }
    .subtitle { text-align:center; margin-bottom:30px; color:#6b7280; font-size:14px; }
    .message { background:#fee2e2; border-left:4px solid #d49ede; padding:10px; margin-bottom:20px; color:#b91c1c; border-radius:6px; }
    input { width:100%; padding:12px; margin-bottom:15px; border:1px solid #95b6e7; border-radius:6px; }
    button { width:100%; padding:12px; background:#4f46e5; color:#fff; border:none; border-radius:6px; cursor:pointer; }
    button:hover { background:#4338ca; }
    .back-link { text-align:center; margin-top:15px; }
    .back-link a { color:#4f46e5; text-decoration:none; }
</style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <p class="subtitle">Sign in to your admin account</p>

        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign In</button>
        </form>
        <div class="back-link"><a href="../index.php">← Back to Website</a></div>
    </div>
</body>
</html>