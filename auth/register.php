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
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if (!$name || !$email || !$password || !$confirm_password) {
            $message = "All fields are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid email format.";
        } elseif ($password !== $confirm_password) {
            $message = "Passwords do not match.";
        } elseif (strlen($password) < 6) {
            $message = "Password must be at least 6 characters.";
        } else {
$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();


            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $message = "Email already registered.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
                $stmt->bind_param("sss", $name, $email, $hash);
                if ($stmt->execute()) {


                    header("Location: login.php?registered=1");
                    exit;
                } else {
                    $message = "Error registering user.";
                }
            }
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Zivora Luxe</title>
    <style>
        body { 
            font-family: 'Arial', sans-serif; 
            background: linear-gradient(135deg, #e6f3ff, #f0e6ff, #e0f2fe);
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh;
            margin: 0;
        }
        .register-container {
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(20px);
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(203, 22, 209, 0.3);
            width: 100%;
            max-width: 420px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .register-container h2 {
            text-align: center;
            color: #b159d8;
            font-size: 2.2em;
            margin-bottom: 35px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
        }
        .register-container input {
            width: 100%;
            padding: 18px;
            margin: 15px 0;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 16px;
            box-sizing: border-box;
            transition: all 0.3s;
        }
        .register-container input:focus {
            outline: none;
            border-color: #b159d8;
            box-shadow: 0 0 0 3px rgba(177,89,216,0.1);
        }
        .register-container button {
            width: 100%;
            padding: 18px;
            background: linear-gradient(45deg, #b159d8, #913fbf);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: bold;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
        }
        .register-container button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(177,89,216,0.4);
        }
        .register-container .message {
            color: #e74c3c;
            text-align: center;
            background: #ffe6e6;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 5px solid #e74c3c;
        }
        .register-container p {
            text-align: center;
            margin-top: 25px;
        }
        .register-container a {
            color: #b159d8;
            text-decoration: none;
            font-weight: bold;
        }
        .register-container a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="register-container">
    <h2>✨ Create Zivora Account</h2>
    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <input type="text" name="name" placeholder="👤 Full Name" required>
        <input type="email" name="email" placeholder="✉️ Email Address" required>
        <input type="password" name="password" placeholder="🔒 Password (6+ chars)" required>
        <input type="password" name="confirm_password" placeholder="🔒 Confirm Password" required>
        <button type="submit">Create Account</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
