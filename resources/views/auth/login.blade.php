<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Zivora Luxe</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f3e6ff; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-box { 
            background: white; 
            padding: 40px; 
            border-radius: 10px; 
            width: 350px; 
            box-shadow: 0 5px 20px rgba(203, 22, 209, 0.2); 
        }
        .login-box h2 { text-align: center; color: #b159d8; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #dddddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #b159d8; border: none; color: white; font-weight: bold; border-radius: 5px; cursor: pointer; }
        button:hover { background: #913fbf; }
        .message { color: red; text-align: center; }
        .link { text-align: center; }
        .link a { color: #b159d8; text-decoration: none; }
        .link a:hover { text-decoration: underline; }
        @if ($errors->any())
            .message { color: red; }
        @endif
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Zivora Luxe Login</h2>

        @if (session('status'))
            <p class="message">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <p class="message">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <label>
                <input type="checkbox" name="remember"> Remember me
            </label>
            <button type="submit">Login</button>
        </form>

        <p class="link">
            Don't have an account? <a href="{{ route('register') }}">Register</a>
        </p>
    </div>
</body>
</html>

