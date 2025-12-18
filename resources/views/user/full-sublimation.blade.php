<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Sublimation - VTA LINK PRINTING SERVICES</title>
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

        .products-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
            position: relative;
            z-index: 1;
            max-width: 800px;
            width: 100%;
        }

        .products-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .product-button {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 30px;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 18px;
            color: #333333;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            font-family: Arial, Helvetica, sans-serif;
            font-weight: 500;
            text-decoration: none;
        }

        .product-button:hover {
            background-color: #f9f9f9;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .product-text {
            color: #333333;
        }

        .plus-icon {
            width: 32px;
            height: 32px;
            border: 2px solid #333333;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
            font-weight: bold;
            color: #333333;
            line-height: 1;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .product-button:hover .plus-icon {
            background-color: #333333;
            color: #ffffff;
            transform: rotate(90deg);
        }

        .bottom-button-container {
            display: flex;
            justify-content: center;
        }

        .uniforms-button {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 30px;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 18px;
            color: #333333;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            font-family: Arial, Helvetica, sans-serif;
            font-weight: 500;
            min-width: 300px;
            text-decoration: none;
        }

        .uniforms-button:hover {
            background-color: #f9f9f9;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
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

            .products-grid {
                grid-template-columns: 1fr;
            }

            .product-button, .uniforms-button {
                padding: 18px 25px;
                font-size: 16px;
            }

            .uniforms-button {
                min-width: 100%;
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
                <div class="page-title">Full Sublimation</div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="products-container">
            <div class="products-grid">
                <a href="{{ route('sizes.dimension.sublimation', ['service_id' => 1]) }}" class="product-button" data-product="Jersey">
                    <span class="product-text">Jersey</span>
                    <span class="plus-icon">+</span>
                </a>
                
                <a href="{{ route('sizes.dimension.sublimation', ['service_id' => 1]) }}" class="product-button" data-product="Longsleeve">
                    <span class="product-text">Longsleeve</span>
                    <span class="plus-icon">+</span>
                </a>
                
                <a href="{{ route('sizes.dimension.sublimation', ['service_id' => 1]) }}" class="product-button" data-product="Pants">
                    <span class="product-text">Pants</span>
                    <span class="plus-icon">+</span>
                </a>
                
                <a href="{{ route('sizes.dimension.sublimation', ['service_id' => 1]) }}" class="product-button" data-product="Singlet">
                    <span class="product-text">Singlet</span>
                    <span class="plus-icon">+</span>
                </a>
                
                <a href="{{ route('sizes.dimension.sublimation', ['service_id' => 1]) }}" class="product-button" data-product="T-shirt">
                    <span class="product-text">T-shirt</span>
                    <span class="plus-icon">+</span>
                </a>
                
                <a href="{{ route('sizes.dimension.sublimation', ['service_id' => 1]) }}" class="product-button" data-product="Raglan">
                    <span class="product-text">Raglan</span>
                    <span class="plus-icon">+</span>
                </a>
                
                <a href="{{ route('sizes.dimension.sublimation', ['service_id' => 1]) }}" class="product-button" data-product="Polo Shirt">
                    <span class="product-text">Polo Shirt</span>
                    <span class="plus-icon">+</span>
                </a>
                
                <a href="{{ route('sizes.dimension.sublimation', ['service_id' => 1]) }}" class="product-button" data-product="Banner">
                    <span class="product-text">Banner</span>
                    <span class="plus-icon">+</span>
                </a>
            </div>

            <div class="bottom-button-container">
                <a href="{{ route('sizes.dimension.sublimation', ['service_id' => 1]) }}" class="uniforms-button" data-product="Uniforms">
                    <span class="product-text">Uniforms</span>
                    <span class="plus-icon">+</span>
                </a>
            </div>
        </div>
    </main>

    <script>
        // Save product selection to sessionStorage before navigating
        document.addEventListener('DOMContentLoaded', function() {
            const allButtons = document.querySelectorAll('.product-button, .uniforms-button');
            
            allButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const productName = this.getAttribute('data-product');
                    
                    // Initialize orderData object
                    let orderData = JSON.parse(sessionStorage.getItem('orderData') || '{}');
                    
                    // Set the service type to "Full Sublimation - [Product]"
                    orderData.serviceType = 'Full Sublimation - ' + productName;
                    
                    // Save to sessionStorage
                    sessionStorage.setItem('orderData', JSON.stringify(orderData));
                });
            });
        });
    
        // Animate page elements on load
        function animatePageLoad() {
            const productButtons = document.querySelectorAll('.product-button');
            const uniformsButton = document.querySelector('.uniforms-button');
            
            // Animate product buttons in grid
            productButtons.forEach((button, index) => {
                button.style.opacity = '0';
                button.style.transform = 'translateY(30px)';
                button.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                
                setTimeout(() => {
                    button.style.opacity = '1';
                    button.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
            // Animate bottom button
            if (uniformsButton) {
                uniformsButton.style.opacity = '0';
                uniformsButton.style.transform = 'translateY(30px)';
                uniformsButton.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                
                setTimeout(() => {
                    uniformsButton.style.opacity = '1';
                    uniformsButton.style.transform = 'translateY(0)';
                }, 400);
            }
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

            // Add animation on page load
            animatePageLoad();
        });
    </script>
</body>
</html>
