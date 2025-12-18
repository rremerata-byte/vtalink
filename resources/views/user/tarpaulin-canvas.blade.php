<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarpaulin/Canvas Printing - VTA LINK PRINTING SERVICES</title>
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
            min-height: 100vh;
            background: linear-gradient(to bottom, #ea2083, #c0deec, #fffafa, #ffda1d);
        }

        .header-container {
            position: relative;
            width: 100%;
            background-color: #f0f0f0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            z-index: 100;
        }

        .header {
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            width: 60px;
            height: 60px;
            position: relative;
            background: white;
            border: 2px solid black;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-diamond {
            width: 50px;
            height: 50px;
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
            margin-left: -25px;
            border-left: 25px solid transparent;
            border-right: 25px solid transparent;
            border-bottom: 25px solid #E94E9F;
        }

        .triangle-bottom {
            bottom: 0;
            left: 50%;
            margin-left: -25px;
            border-left: 25px solid transparent;
            border-right: 25px solid transparent;
            border-top: 25px solid #FFD700;
        }

        .triangle-left {
            left: 0;
            top: 50%;
            margin-top: -25px;
            border-top: 25px solid transparent;
            border-bottom: 25px solid transparent;
            border-right: 25px solid #00FFFF;
        }

        .triangle-right {
            right: 0;
            top: 50%;
            margin-top: -25px;
            border-top: 25px solid transparent;
            border-bottom: 25px solid transparent;
            border-left: 25px solid #333333;
        }

        .logo-letters {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 18px;
            font-weight: bold;
            color: white;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }

        .page-title {
            font-size: 24px;
            font-weight: bold;
            color: #333333;
            font-family: 'Times New Roman', serif;
            white-space: nowrap;
        }

        .main-content {
            position: relative;
            min-height: calc(100vh - 100px);
            padding: 60px 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background: linear-gradient(to bottom, #ea2083, #c0deec, #fffafa, #ffda1d);
        }

        .services-wrapper {
            display: flex;
            gap: 40px;
            position: relative;
            z-index: 1;
            max-width: 900px;
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
        }

        .service-category {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 25px;
            width: 380px;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .category-tab {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 30px;
            padding: 12px 40px;
            font-size: 18px;
            font-weight: bold;
            color: #333333;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            text-align: center;
            min-width: 250px;
            font-family: Arial, Helvetica, sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .service-list {
            list-style: none;
            width: 100%;
        }

        .service-item {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 30px;
            padding: 15px 20px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 16px;
            color: #333333;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
            font-family: Arial, Helvetica, sans-serif;
            text-decoration: none;
        }

        .service-item:hover {
            background-color: #f9f9f9;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .service-name {
            font-weight: 500;
            color: #333333;
        }

        .add-icon {
            width: 28px;
            height: 28px;
            border: 2px solid #333333;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
            color: #333333;
            line-height: 1;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .service-item:hover .add-icon {
            background-color: #333333;
            color: #ffffff;
            transform: rotate(90deg);
        }

        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }

            .page-title {
                font-size: 20px;
            }

            .main-content {
                padding: 40px 20px;
            }

            .services-wrapper {
                flex-direction: column;
                align-items: center;
                gap: 30px;
            }

            .service-category {
                width: 100%;
                max-width: 400px;
            }
        }
    </style>
</head>
<body>
    <header class="header-container">
        <div class="header">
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
                <div class="page-title">Tarpaulin/ Canvas Printing</div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="services-wrapper">
            <div class="service-category">
                <div class="category-tab">TARPAULIN</div>
                <ul class="service-list">
                    <a href="{{ route('sizes.dimension', ['service_id' => 5]) }}" class="service-item" data-service="Tarpaulin - Birthday">
                        <span class="service-name">Birthday</span>
                        <span class="add-icon">+</span>
                    </a>
                    <a href="{{ route('sizes.dimension', ['service_id' => 5]) }}" class="service-item" data-service="Tarpaulin - Christening">
                        <span class="service-name">Christening</span>
                        <span class="add-icon">+</span>
                    </a>
                    <a href="{{ route('sizes.dimension', ['service_id' => 5]) }}" class="service-item" data-service="Tarpaulin - Event Party">
                        <span class="service-name">Event Party</span>
                        <span class="add-icon">+</span>
                    </a>
                    <a href="{{ route('sizes.dimension', ['service_id' => 5]) }}" class="service-item" data-service="Tarpaulin - Wedding">
                        <span class="service-name">Wedding</span>
                        <span class="add-icon">+</span>
                    </a>
                    <a href="{{ route('sizes.dimension', ['service_id' => 5]) }}" class="service-item" data-service="Tarpaulin - Election">
                        <span class="service-name">Election</span>
                        <span class="add-icon">+</span>
                    </a>
                </ul>
            </div>

            <div class="service-category">
                <div class="category-tab">CANVASS</div>
                <ul class="service-list">
                    <a href="{{ route('sizes.dimension', ['service_id' => 5]) }}" class="service-item" data-service="Canvas - Portrait">
                        <span class="service-name">Portrait</span>
                        <span class="add-icon">+</span>
                    </a>
                    <a href="{{ route('sizes.dimension', ['service_id' => 5]) }}" class="service-item" data-service="Canvas - Directory">
                        <span class="service-name">Directory</span>
                        <span class="add-icon">+</span>
                    </a>
                </ul>
            </div>
        </div>
    </main>

    <script>
        // Animate page elements on load
        function animatePageLoad() {
            const categories = document.querySelectorAll('.service-category');
            const serviceItems = document.querySelectorAll('.service-item');
            
            // Animate categories
            categories.forEach((category, index) => {
                category.style.opacity = '0';
                category.style.transform = 'translateY(30px)';
                category.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                
                setTimeout(() => {
                    category.style.opacity = '1';
                    category.style.transform = 'translateY(0)';
                }, index * 200);
            });
            
            // Animate service items
            serviceItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateX(-20px)';
                item.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateX(0)';
                }, 400 + (index * 50));
            });
        }

        // Logo hover effect
        document.addEventListener('DOMContentLoaded', function() {
            const logo = document.querySelector('.logo');
            if (logo) {
                logo.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.1)';
                    this.style.transition = 'transform 0.3s ease';
                });
                
                logo.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            }

            // Save service type to sessionStorage when clicking a service
            const serviceItems = document.querySelectorAll('.service-item');
            serviceItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    const serviceName = this.getAttribute('data-service');
                    if (serviceName) {
                        let orderData = JSON.parse(sessionStorage.getItem('orderData') || '{}');
                        orderData.serviceType = serviceName;
                        sessionStorage.setItem('orderData', JSON.stringify(orderData));
                        console.log('Service type saved:', serviceName);
                    }
                });
            });

            // Add animation on page load
            animatePageLoad();
        });
    </script>
</body>
</html>
