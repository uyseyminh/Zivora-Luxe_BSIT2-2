<?php
session_start();
require_once '../config/config.php';

$message = "";

// Show message after registration
if(isset($_GET['registered']) && $_GET['registered'] == 1){
    $message = "Registration successful! Please login.";
}

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // CSRF check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $message = 'Invalid request';
    } else {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        // Check if email exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();


        if($user){
            if(password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header("Location: ../index.php");
                exit;
            }else{
                $message = "Incorrect password.";
            }
        }else{
            $message = "Email not found.";
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Login - Zivora Luxe</title>
<style>
body{
    font-family: 'Arial', sans-serif;
    background: linear-gradient(135deg, #e6f3ff, #f0e6ff, #e0f2fe);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}
.login-box{
    background: rgba(255,255,255,0.98);
    backdrop-filter: blur(20px);
    padding:50px;
    border-radius:20px;
    width:380px;
    box-shadow:0 20px 60px rgba(203, 22, 209, 0.3);
    border: 1px solid rgba(255,255,255,0.2);
}
.login-box h2{
    text-align:center;
    color:#b159d8;
    font-size:2.2em;
    margin-bottom:35px;
    text-shadow:1px 1px 3px rgba(0,0,0,0.1);
}
.login-box input{
    width:100%;
    padding:18px;
    margin:15px 0;
    border:2px solid #e0e0e0;
    border-radius:12px;
    font-size:16px;
    box-sizing:border-box;
    transition: all 0.3s;
}
.login-box input:focus{
    outline:none;
    border-color:#b159d8;
    box-shadow:0 0 0 3px rgba(177,89,216,0.1);
}
.login-box button{
    width:100%;
    padding:18px;
    background: linear-gradient(45deg, #b159d8, #913fbf);
    border:none;
    color:white;
    font-weight:bold;
    font-size:18px;
    border-radius:12px;
    cursor:pointer;
    transition: all 0.3s;
    margin-top:15px;
}
.login-box button:hover{
    transform: translateY(-2px);
    box-shadow:0 10px 30px rgba(177,89,216,0.4);
}
.login-box .message{
    color:#e74c3c;
    text-align:center;
    background: #ffe6e6;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    border-left: 5px solid #e74c3c;
}
.login-box p{
    text-align:center;
    margin-top:25px;
}
.login-box a{
    color:#b159d8;
    text-decoration:none;
    font-weight: bold;
}
.login-box a:hover{
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="login-box">
    <h2>✨ Zivora Luxe Login</h2>
    <?php if($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <input type="email" name="email" placeholder="✉️ Email Address" required>
        <input type="password" name="password" placeholder="🔒 Password" required>
        <button type="submit">Login to Luxe</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register here</a></p>

</div>
</body>
</html>
