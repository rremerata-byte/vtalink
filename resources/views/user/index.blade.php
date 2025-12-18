<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VTA LINK PRINTING SERVICES</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #333333;
            overflow-x: hidden;
        }

        .pink-strip {
            width: 100%;
            height: 15px;
            background-color: #E94E9F;
        }

        .header {
            background: linear-gradient(to right, #E0F2F7, #F0F8FF);
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100px;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            width: 80px;
            height: 80px;
            position: relative;
            background: white;
            border: 2px solid black;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .logo-diamond {
            width: 60px;
            height: 60px;
            position: relative;
            transform: rotate(45deg);
        }

        .logo-triangle {
            position: absolute;
            width: 0;
            height: 0;
            z-index: 1;
        }

        .triangle-top {
            top: 0;
            left: 50%;
            margin-left: -30px;
            border-left: 30px solid transparent;
            border-right: 30px solid transparent;
            border-bottom: 30px solid #007bff;
        }

        .triangle-bottom {
            bottom: 0;
            left: 50%;
            margin-left: -30px;
            border-left: 30px solid transparent;
            border-right: 30px solid transparent;
            border-top: 30px solid #E94E9F;
        }

        .triangle-left {
            left: 0;
            top: 50%;
            margin-top: -30px;
            border-top: 30px solid transparent;
            border-bottom: 30px solid transparent;
            border-right: 30px solid #00FFFF;
        }

        .triangle-right {
            right: 0;
            top: 50%;
            margin-top: -30px;
            border-top: 30px solid transparent;
            border-bottom: 30px solid transparent;
            border-left: 30px solid #FFD700;
        }

        .logo-letters {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 24px;
            font-weight: bold;
            color: white;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }

        .company-name {
            font-size: 18px;
            font-weight: 600;
            color: #333333;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #333333;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #E94E9F;
        }

        .main-content {
            background: linear-gradient(to bottom, #E0F2F7, #FFFACD, #FFD700);
            min-height: calc(100vh - 115px);
            padding: 60px 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tagline {
            text-align: center;
            font-style: italic;
        }

        .tagline-line1 {
            font-size: 48px;
            font-weight: bold;
            color: #333333;
            margin-bottom: 10px;
        }

        .tagline-line2 {
            font-size: 36px;
            color: #333333;
        }

        .floating-contact-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #E94E9F;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(233, 78, 159, 0.4);
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div class="pink-strip"></div>
    <header class="header">
          <div class="logo-section">
                <div class="logo">
                    <div class="logo-diamond">
                        <div class="logo-triangle triangle-top"></div>
                        <div class="logo-triangle triangle-bottom"></div>
                        <div class="logo-triangle triangle-left"></div>
                        <div class="logo-triangle triangle-right"></div>
                        <div class="logo-letters">VTA</div>
                    </div>
                </div>
                <div class="company-name">VTA LINK PRINTING SERVICES</div>
            </div>
        <nav>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}">HOME</a></li>
                <li><a href="{{ route('about') }}">ABOUT</a></li>
                <li><a href="{{ route('services') }}">SERVICES</a></li>
                @auth
                    <li><a href="{{ route('order.history') }}">MY ORDERS</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" style="background: none; border: none; cursor: pointer; color: #333; font-size: 14px; font-weight: 500;">LOG OUT</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('auth') }}">LOG IN </a></li>
                @endauth
            </ul>
        </nav>
    </header>

    <section class="main-content">
        <div class="tagline">
            <div class="tagline-line1">Your Vision</div>
            <div class="tagline-line2">printed, Delivered</div>
        </div>
    </section>

    <a href="{{ route('contact') }}" class="floating-contact-btn" title="Contact Us">📞</a>
</body>
</html>
