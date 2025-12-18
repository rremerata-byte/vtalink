<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - VTA LINK PRINTING SERVICES</title>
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
            cursor: pointer;
            background: none;
            border: none;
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
            background: linear-gradient(to bottom, #FFE55C, #F0F8FF);
            min-height: calc(100vh - 115px);
            padding: 80px 40px;
        }

        .section-title {
            font-size: 42px;
            font-weight: bold;
            color: #333333;
            margin-bottom: 50px;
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

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid #E94E9F;
            opacity: 0;
            transform: translateY(30px);
        }

        .service-card.loaded {
            opacity: 1;
            transform: translateY(0);
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.15);
        }

        .service-icon {
            font-size: 48px;
            margin-bottom: 15px;
            text-align: center;
        }

        .service-title {
            font-size: 24px;
            font-weight: bold;
            color: #333333;
            margin-bottom: 15px;
            text-align: center;
        }

        .service-description {
            font-size: 16px;
            line-height: 1.6;
            color: #555555;
            text-align: center;
            margin-bottom: 20px;
        }

        .service-price {
            font-size: 20px;
            font-weight: bold;
            color: #E94E9F;
            text-align: center;
            margin-bottom: 15px;
        }

        .order-btn {
            display: block;
            width: 100%;
            padding: 12px 24px;
            background: #E94E9F;
            color: white;
            text-decoration: none;
            text-align: center;
            border-radius: 5px;
            font-weight: 600;
            transition: background 0.3s ease;
        }

        .order-btn:hover {
            background: #d43d8a;
        }

        .service-card.featured {
            border-top-color: #007bff;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        }

        .no-services {
            text-align: center;
            font-size: 18px;
            color: #555;
            padding: 40px;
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

            .services-grid {
                grid-template-columns: 1fr;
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
                    <li><a href="{{ route('about') }}">ABOUT</a></li>
                    <li><a href="{{ route('services') }}" class="active">SERVICES</a></li>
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
        <h2 class="section-title">Our Services</h2>
        <div class="services-grid">
            @forelse($services as $index => $service)
                <div class="service-card @if($index === 0) featured @endif" style="transition-delay: {{ $index * 0.1 }}s;">
                    <div class="service-icon">
                        @if(stripos($service->name, 'tarpaulin') !== false || stripos($service->name, 'canvas') !== false)
                            🎨
                        @elseif(stripos($service->name, 'plaque') !== false)
                            🏆
                        @elseif(stripos($service->name, 'photo') !== false)
                            📸
                        @elseif(stripos($service->name, 'sticker') !== false)
                            🏷️
                        @elseif(stripos($service->name, 'sublimation') !== false)
                            👕
                        @else
                            🖨️
                        @endif
                    </div>
                    <h3 class="service-title">{{ $service->name }}</h3>
                    <p class="service-description">{{ $service->description }}</p>
                    @if($service->price)
                        <div class="service-price">₱{{ number_format($service->price, 2) }}</div>
                    @endif
                    @auth
                        <a href="{{ route('order.form', ['service_id' => $service->id]) }}" class="order-btn">Order Now</a>
                    @else
                        <a href="{{ route('auth') }}" class="order-btn">Login to Order</a>
                    @endauth
                </div>
            @empty
                <div class="no-services">
                    <p>No services available at the moment. Please check back later.</p>
                </div>
            @endforelse
        </div>
    </main>

    <script>
        // Add animation on page load
        window.addEventListener('load', function() {
            const serviceCards = document.querySelectorAll('.service-card');
            
            setTimeout(() => {
                serviceCards.forEach((card) => {
                    card.classList.add('loaded');
                });
            }, 100);
        });
    </script>
</body>
</html>
