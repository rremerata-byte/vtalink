<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Our Services - VTA LINK PRINTING SERVICES</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #333333;
            background: #f5f5f5;
            min-height: 100vh;
        }

        /* Header Section */
        .header {
            background: linear-gradient(to right, #E0F2F7, #F0F8FF);
            padding: 20px 40px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1400px;
            margin: 0 auto;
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

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-section {
            display: flex;
            align-items: center;
        }

        .header-nav {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .order-history-link, .logout-link-btn {
            background: #E94E9F;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(233, 78, 159, 0.3);
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .logout-link-btn {
            background: #dc3545;
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
        }

        .order-history-link:hover, .logout-link-btn:hover {
            transform: translateY(-2px);
        }

        .order-history-link:hover {
            background: #d13d8a;
            box-shadow: 0 4px 12px rgba(233, 78, 159, 0.4);
        }

        .order-history-link[style*="background: #28a745"]:hover {
            background: #218838 !important;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4) !important;
        }

        .logout-link-btn:hover {
            background: #c82333;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
        }

        .search-bar {
            padding: 12px 20px;
            border: 1px solid #ddd;
            border-radius: 25px;
            font-size: 14px;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f5f5;
            color: #333333;
            width: 300px;
            transition: all 0.3s ease;
        }

        .search-bar:focus {
            outline: none;
            border-color: #E94E9F;
            background: white;
            box-shadow: 0 2px 8px rgba(233, 78, 159, 0.1);
        }

        .search-bar::placeholder {
            color: #999;
        }

        /* Main Content */
        .main-content {
            padding: 60px 40px;
            max-width: 1400px;
            margin: 0 auto;
            text-align: center;
        }

        .page-title {
            font-size: 42px;
            font-weight: normal;
            font-style: italic;
            color: #333333;
            margin-bottom: 60px;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* Services Container */
        .services-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .service-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            transition: transform 0.3s ease;
            text-decoration: none;
        }

        .service-item:hover {
            transform: translateY(-5px);
        }

        .service-icon {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: white;
            border: 3px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .service-item:hover .service-icon {
            border-color: #E94E9F;
            box-shadow: 0 6px 12px rgba(233, 78, 159, 0.2);
        }

        .icon-image {
            width: 90px;
            height: 90px;
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Service Icon Images */
        .tarpaulin-icon {
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect fill="%23ddd" x="10" y="20" width="80" height="40" rx="2"/><rect fill="%23999" x="15" y="25" width="70" height="30" rx="1"/><circle fill="%23666" cx="20" cy="40" r="3"/><circle fill="%23666" cx="80" cy="40" r="3"/><circle fill="%23333" cx="25" cy="65" r="4"/><circle fill="%23333" cx="75" cy="65" r="4"/></svg>');
        }

        .plaques-icon {
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect fill="%23d4a574" x="15" y="10" width="25" height="35" rx="2"/><rect fill="%23c9a06b" x="20" y="15" width="15" height="10" rx="1"/><rect fill="%23d4a574" x="50" y="15" width="25" height="35" rx="2"/><rect fill="%23c9a06b" x="55" y="20" width="15" height="10" rx="1"/><rect fill="%23d4a574" x="40" y="25" width="25" height="35" rx="2"/><rect fill="%23c9a06b" x="45" y="30" width="15" height="10" rx="1"/></svg>');
        }

        .photo-print-icon {
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect fill="%23fff" x="15" y="20" width="20" height="15" rx="1" stroke="%23333" stroke-width="0.5"/><rect fill="%23f0f0f0" x="20" y="25" width="10" height="8" rx="0.5"/><rect fill="%23fff" x="45" y="25" width="20" height="15" rx="1" stroke="%23333" stroke-width="0.5"/><rect fill="%23f0f0f0" x="50" y="30" width="10" height="8" rx="0.5"/><rect fill="%23fff" x="25" y="50" width="20" height="15" rx="1" stroke="%23333" stroke-width="0.5"/><rect fill="%23f0f0f0" x="30" y="55" width="10" height="8" rx="0.5"/><rect fill="%23fff" x="60" y="45" width="20" height="15" rx="1" stroke="%23333" stroke-width="0.5"/><rect fill="%23f0f0f0" x="65" y="50" width="10" height="8" rx="0.5"/></svg>');
        }

        .stickers-icon {
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle fill="%23ff6b6b" cx="25" cy="30" r="8"/><rect fill="%234ecdc4" x="40" y="20" width="16" height="16" rx="2"/><polygon fill="%23ffe66d" points="65,25 75,35 65,45 55,35"/><ellipse fill="%23a8e6cf" cx="30" cy="60" rx="10" ry="6"/><rect fill="%23ffd93d" x="50" y="55" width="14" height="14" rx="3"/><circle fill="%23ff9ff3" cx="75" cy="60" r="7"/></svg>');
        }

        .sublimation-icon {
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path fill="%23333" d="M20 25 L80 25 L85 35 L80 75 L20 75 L15 35 Z"/><path fill="%23dc3545" d="M20 25 L80 25 L82 32 L78 70 L20 70 L18 32 Z"/><rect fill="%23fff" x="35" y="40" width="30" height="20" rx="2"/><circle fill="%23333" cx="45" cy="50" r="5"/><rect fill="%23333" x="50" y="47" width="12" height="6" rx="1"/></svg>');
        }

        .service-name {
            font-size: 16px;
            font-weight: 500;
            color: #333333;
            font-family: Arial, Helvetica, sans-serif;
            margin-top: 5px;
        }

        .instruction-text {
            font-size: 16px;
            color: #999;
            font-family: Arial, Helvetica, sans-serif;
            margin-top: 30px;
            font-style: normal;
        }

        /* Floating Contact Button */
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
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }

        .floating-contact-btn:hover {
            background: #d13d8a;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(233, 78, 159, 0.6);
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 4px 12px rgba(233, 78, 159, 0.4);
            }
            50% {
                box-shadow: 0 4px 20px rgba(233, 78, 159, 0.6);
            }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .services-container {
                gap: 30px;
            }

            .service-icon {
                width: 100px;
                height: 100px;
            }

            .icon-image {
                width: 75px;
                height: 75px;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
            }

            .header-right {
                flex-direction: column;
                width: 100%;
                gap: 15px;
            }

            .search-bar {
                width: 100%;
                max-width: 300px;
            }

            .header-nav {
                width: 100%;
                flex-direction: column;
                gap: 10px;
            }

            .order-history-link,
            .logout-link-btn {
                width: 100%;
                justify-content: center;
            }

            .page-title {
                font-size: 32px;
                margin-bottom: 40px;
            }

            .services-container {
                gap: 25px;
            }

            .service-icon {
                width: 90px;
                height: 90px;
            }

            .icon-image {
                width: 70px;
                height: 70px;
            }

            .service-name {
                font-size: 14px;
            }

            .instruction-text {
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 40px 20px;
            }

            .services-container {
                flex-direction: column;
                gap: 30px;
            }

            .floating-contact-btn {
                width: 50px;
                height: 50px;
                font-size: 20px;
                bottom: 20px;
                right: 20px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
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
            <div class="header-right">
                <div class="search-section">
                    <input type="text" class="search-bar" id="searchBar" placeholder="Search">
                </div>
                <nav class="header-nav">
                    <a href="{{ route('contact') }}" class="order-history-link" style="background: #28a745; box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);">📧 Contact Us</a>
                    <a href="{{ route('order.history') }}" class="order-history-link">📦 Order History</a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-link-btn">🚪 Logout</button>
                    </form>
                </nav>
            </div>
        </div>
    </header>

    <main class="main-content">
        <h1 class="page-title">Explore Our Services</h1>
        
        <div class="services-container" id="servicesContainer">
            @foreach($services as $service)
                @php
                    $serviceRoute = route('order.form', ['service_id' => $service->id]);
                    if(stripos($service->name, 'tarpaulin') !== false || stripos($service->name, 'canvas') !== false) {
                        $serviceRoute = route('tarpaulin.canvas');
                    } elseif(stripos($service->name, 'plaque') !== false) {
                        $serviceRoute = route('plaques');
                    } elseif(stripos($service->name, 'photo') !== false || stripos($service->name, 'signage') !== false) {
                        $serviceRoute = route('photo.print');
                    } elseif(stripos($service->name, 'sticker') !== false) {
                        $serviceRoute = route('stickers');
                    } elseif(stripos($service->name, 'sublimation') !== false) {
                        $serviceRoute = route('full.sublimation');
                    }
                @endphp
                <a href="{{ $serviceRoute }}" class="service-item" data-service="{{ strtolower(str_replace(' ', '-', $service->name)) }}">
                    <div class="service-icon">
                        <div class="icon-image 
                            @if(stripos($service->name, 'tarpaulin') !== false || stripos($service->name, 'canvas') !== false)
                                tarpaulin-icon
                            @elseif(stripos($service->name, 'plaque') !== false)
                                plaques-icon
                            @elseif(stripos($service->name, 'photo') !== false)
                                photo-print-icon
                            @elseif(stripos($service->name, 'sticker') !== false)
                                stickers-icon
                            @elseif(stripos($service->name, 'sublimation') !== false)
                                sublimation-icon
                            @endif
                        "></div>
                    </div>
                    <p class="service-name">{{ $service->name }}</p>
                </a>
            @endforeach
        </div>

        <p class="instruction-text">Click any icons what services what you want us to do.</p>
    </main>

    <script>
        // Search functionality
        const searchBar = document.getElementById('searchBar');
        const servicesContainer = document.getElementById('servicesContainer');
        const serviceItems = servicesContainer.querySelectorAll('.service-item');

        searchBar.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            serviceItems.forEach(item => {
                const serviceName = item.querySelector('.service-name').textContent.toLowerCase();
                if (serviceName.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
