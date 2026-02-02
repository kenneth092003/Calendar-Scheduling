<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Scheduler App</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Poppins, Arial, sans-serif;
            height: 100vh;
            display: flex;
            background: linear-gradient(270deg, #00BFFF, #ffffff);
            background-size: 400% 400%;
            animation: moveGradient 8s ease infinite;
        }

        @keyframes moveGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            display: flex;
            width: 100%;
            max-width: 1000px;
            margin: auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 15px;
            overflow: hidden;
            height: 500px;

        }

        .left-panel {
            flex: 1;
            background-color: white;
            padding: 40px 30px;
        }

        .left-panel h1 {
            color: #00BFFF;
            margin-bottom: 10px;
            text-align: center;
        }

        .left-panel p {
            text-align: center;
            margin-bottom: 30px;
            font-size: 16px;
            color: #666;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #00BFFF;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #009ACD;
        }

        .signup-link {
            margin-top: 15px;
            display: block;
            color: #00BFFF;
            text-align: center;
            text-decoration: none;
        }

        .signup-link:hover {
            text-decoration: underline;
        }

        .right-panel {
            flex: 1;
            background-color: #00BFFF;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 30px;
            text-align: center;
        }

        .right-panel h2 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        .right-panel p {
            font-size: 16px;
            margin-bottom: 30px;
        }

        .right-panel a {
            text-decoration: none;
            padding: 12px 30px;
            background-color: white;
            color: #00BFFF;
            border-radius: 20px;
            font-weight: bold;
            transition: 0.3s;
        }

        .right-panel a:hover {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Login form on the LEFT -->
    <div class="left-panel">
        <h1>Sign In</h1>
        <p>Use Your Email Account</p>

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class="form-group">
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit">Login</button>
        </form>

        <a href="{{ url('/register') }}" class="signup-link">Don't have an account? Sign Up</a>
    </div>

    <!-- Blue panel on the RIGHT -->
    <div class="right-panel">
        <h2>Welcome Back</h2>
        <p>Enter your personal details and start your schedule and events with us.</p>
        <a href="{{ url('/register') }}">Sign Up</a>
    </div>
</div>

</body>
</html>