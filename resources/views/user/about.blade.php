<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - VTA LINK PRINTING SERVICES</title>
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

        /* Header Section */
        .header-container {
            position: relative;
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

        .nav-links a, .nav-links button {
            text-decoration: none;
            color: #333333;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s ease;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .nav-links a:hover, .nav-links button:hover {
            color: #E94E9F;
        }

        .nav-links a.active {
            color: #E94E9F;
        }

        /* Main Content Area */
        .main-content {
            background: linear-gradient(to bottom, #F0F8FF, #FFD700);
            min-height: calc(100vh - 115px);
            padding: 80px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .section-title {
            font-size: 42px;
            font-weight: bold;
            color: #333333;
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background-color: #E94E9F;
        }

        .about-content {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards 0.1s;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .about-text {
            font-size: 18px;
            line-height: 1.8;
            color: #333333;
            margin-bottom: 25px;
        }

        .about-text:last-child {
            margin-bottom: 0;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                height: auto;
                padding: 15px 20px;
            }

            .logo-section {
                margin-bottom: 15px;
            }

            .nav-links {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .main-content {
                padding: 60px 20px;
            }

            .section-title {
                font-size: 32px;
            }

            .about-text {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="header-container">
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
                    <li><a href="{{ route('about') }}" class="active">ABOUT</a></li>
                    <li><a href="{{ route('services') }}">SERVICES</a></li>
                    @auth
                        <li><a href="{{ route('order.history') }}">MY ORDERS</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit">LOG OUT</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('auth') }}">LOG IN</a></li>
                    @endauth
                </ul>
            </nav>
        </header>
    </div>

    <main class="main-content">
        <h2 class="section-title">About Us</h2>
        <div class="about-content">
            <p class="about-text">
                Welcome to VTA Link Printing Services, your trusted partner in high-quality printing solutions. 
                With years of experience in the printing industry, we specialize in bringing your vision to life 
                through exceptional print quality and professional service.
            </p>
            <p class="about-text">
                At VTA Link Printing Services, we understand that every project is unique. Whether you need 
                large-format printing for banners and signage, or custom printing solutions for your business, 
                we combine cutting-edge technology with expert craftsmanship to deliver outstanding results.
            </p>
            <p class="about-text">
                Our commitment to excellence, attention to detail, and customer satisfaction sets us apart. 
                We pride ourselves on quick turnaround times, competitive pricing, and personalized service 
                that ensures your printing needs are met with precision and care.
            </p>
            <p class="about-text">
                Trust VTA Link Printing Services to transform your ideas into stunning printed materials 
                that make a lasting impression. Your vision, printed and delivered with excellence.
            </p>
        </div>
    </main>
</body>
</html>
