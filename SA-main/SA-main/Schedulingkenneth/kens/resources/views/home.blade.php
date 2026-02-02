<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scheduler App</title>

    <style>
        html, body {
            margin: 0;
            padding: 0;
            font-family: Poppins, Arial, sans-serif;
            background: white;
            color: #333;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            background: linear-gradient(to right, #00BFFF, #00BFFF);
            color: white;
        }

        .logo img {
            height: 90px; /* enlarged logo */
            max-height: 100px;
        }

        .nav-buttons a {
            text-decoration: none;
            margin-left: 15px;
            padding: 12px 30px; /* slightly larger buttons */
            border-radius: 20px; /* fixed to 20px */
            font-weight: bold;
            font-size: 16px; /* slightly bigger text */
            transition: 0.3s;
        }

        .nav-buttons .login {
            background-color: #e6f7ff;
            color: #333;
        }

        .nav-buttons .login:hover {
            background-color: #ccefff;
        }

        .nav-buttons .signup {
            background-color: white;
            color: #333;
        }

        .nav-buttons .signup:hover {
            background-color: #f0f0f0;
        }

        .hero {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 50px;
            gap: 60px;
            flex-grow: 1;
        }

        .hero-text {
            max-width: 600px;
            text-align: center;
        }

        .hero-text h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .hero-text p {
            font-size: 22px;
            margin-bottom: 35px;
        }

        .cta {
            padding: 16px 45px;
            background-color: #00BFFF;
            color: white;
            text-decoration: none;
            border-radius: 40px;
            font-size: 18px;
            font-weight: bold;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .cta:hover {
            background-color: #009ACD;
            transform: scale(1.05);
        }

        .hero-img img {
            width: 480px; /* enlarged image */
        }

        footer {
            text-align: center;
            padding: 20px;
            background-color: #E0F7FF;
            color: #333;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <img src="{{ asset('images/logo (3).png') }}" alt="Scheduler App Logo">
    </div>

    <div class="nav-buttons">
        <a href="{{ url('/login') }}" class="login">Log In</a>
        <a href="{{ url('/register') }}" class="signup">Sign Up</a>
    </div>
</header>

<section class="hero">
    <div class="hero-text">
        <h1>Welcome to CalenSynch App</h1>
        <p>Plan your events, never miss an appointment, and stay organized with our simple calendar system.</p>
        <a href="{{ url('/register') }}" class="cta">
            Get Started →
        </a>
    </div>

    <div class="hero-img">
        <img src="{{ asset('images/hero.png') }}" alt="Scheduler Illustration">
    </div>
</section>

<footer>
    © 2025 Scheduler App. All rights reserved.
</footer>

</body>
</html>