<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Scheduler App</title>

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
            background-color: #00BFFF;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 30px;
            text-align: center;
        }

        .left-panel h2 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        .left-panel p {
            font-size: 16px;
            margin-bottom: 30px;
        }

        .left-panel a {
            text-decoration: none;
            padding: 12px 30px;
            background-color: white;
            color: #00BFFF;
            border-radius: 20px;
            font-weight: bold;
            transition: 0.3s;
        }

        .left-panel a:hover {
            background-color: #f0f0f0;
        }

        .right-panel {
            flex: 1;
            background-color: white;
            padding: 40px 30px;
        }

        .right-panel h1 {
            color: #00BFFF;
            margin-bottom: 10px;
            text-align: center;
        }

        .right-panel p {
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

        .form-group .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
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

        .success {
            color: green;
            font-size: 14px;
            margin-bottom: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="left-panel">
        <h2>Hi Friend!</h2>
        <p>To keep connection with us please log in your personal info.</p>
        <a href="{{ url('/login') }}">Sign In</a>
    </div>

    <div class="right-panel">
        <h1>Sign Up</h1>
        <p>Create Your Account</p>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <div class="form-group">
                <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
            </div>

            <button type="submit">Sign Up</button>
        </form>
    </div>
</div>

</body>
</html>