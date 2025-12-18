<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - VTA LINK PRINTING SERVICES</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #333333;
            background: linear-gradient(to bottom, 
                #ea2082,
                #c0deec,
                #fffafa,
                #ffda1d 100%
            );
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

        .order-history-link, .logout-link-btn, .explore-services-link {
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

        .order-history-link:hover, .logout-link-btn:hover, .explore-services-link:hover {
            transform: translateY(-2px);
        }

        .order-history-link:hover, .explore-services-link:hover {
            background: #d13d8a;
            box-shadow: 0 4px 12px rgba(233, 78, 159, 0.4);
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
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
            color: #333333;
        }

        .page-title {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333333;
        }

        .page-subtitle {
            font-size: 18px;
            color: #666666;
        }

        /* Order History Container */
        .order-history-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .order-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .order-id {
            font-size: 18px;
            font-weight: bold;
            color: #E94E9F;
        }

        .order-date {
            font-size: 14px;
            color: #666666;
        }

        .service-badge {
            display: inline-block;
            background: #E94E9F;
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin-top: 10px;
        }

        .order-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .detail-label {
            font-size: 12px;
            color: #999999;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 16px;
            color: #333333;
            font-weight: 500;
        }

        .order-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-top: 10px;
        }

        .status-pending {
            background: #FFF3CD;
            color: #856404;
        }

        .status-completed {
            background: #D4EDDA;
            color: #155724;
        }

        .status-processing {
            background: #D1ECF1;
            color: #0C5460;
        }

        .order-notes {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .notes-title {
            font-size: 14px;
            font-weight: 600;
            color: #666666;
            margin-bottom: 8px;
        }

        .notes-content {
            font-size: 14px;
            color: #333333;
            line-height: 1.6;
        }

        /* Order Image */
        .order-image-section {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }

        .image-title {
            font-size: 14px;
            font-weight: 600;
            color: #666666;
            margin-bottom: 10px;
        }

        .order-image {
            max-width: 100%;
            max-height: 300px;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .order-image:hover {
            transform: scale(1.02);
            border-color: #E94E9F;
        }

        .image-placeholder {
            display: inline-block;
            padding: 10px 20px;
            background: #f9f9f9;
            color: #999;
            border-radius: 8px;
            font-size: 14px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .empty-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .empty-state h2 {
            font-size: 24px;
            color: #333333;
            margin-bottom: 10px;
        }

        .empty-state p {
            font-size: 16px;
            color: #666666;
            margin-bottom: 30px;
        }

        .btn-primary {
            display: inline-block;
            background: #E94E9F;
            color: white;
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #d13d8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(233, 78, 159, 0.3);
        }

        /* Responsive Design */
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
            .logout-link-btn,
            .explore-services-link {
                width: 100%;
                justify-content: center;
            }

            .page-title {
                font-size: 28px;
            }

            .order-header {
                flex-direction: column;
                gap: 10px;
            }

            .order-details {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .order-card {
                padding: 20px;
            }

            .page-title {
                font-size: 24px;
            }

            .page-subtitle {
                font-size: 16px;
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
                    <a href="{{ route('explore.services') }}" class="explore-services-link">🔍 Explore Services</a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-link-btn">🚪 Logout</button>
                    </form>
                </nav>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Order History</h1>
            <p class="page-subtitle">View all your past orders</p>
        </div>

        @if($orders->count() > 0)
            <div class="order-history-container">
                @foreach($orders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-id">Order #{{ $order->id }}</div>
                                <div class="order-date">{{ $order->created_at->format('F d, Y - h:i A') }}</div>
                                <span class="service-badge">{{ $order->service_name ?? $order->service->name }}</span>
                            </div>
                            <span class="order-status status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        </div>

                        <div class="order-details">
                            <div class="detail-item">
                                <span class="detail-label">Service</span>
                                <span class="detail-value">{{ $order->service_name ?? $order->service->name }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Quantity</span>
                                <span class="detail-value">{{ $order->quantity }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Total Price</span>
                                <span class="detail-value">₱{{ number_format($order->total_price, 2) }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Status</span>
                                <span class="detail-value">{{ ucfirst($order->status) }}</span>
                            </div>
                        </div>

                        @if($order->notes)
                            <div class="order-notes">
                                <div class="notes-title">Special Instructions:</div>
                                <div class="notes-content">{{ $order->notes }}</div>
                            </div>
                        @endif

                        @if($order->image)
                            <div class="order-image-section">
                                <div class="image-title">📎 Uploaded Design:</div>
                                <img src="{{ asset('storage/' . $order->image) }}" 
                                     alt="Order Design" 
                                     class="order-image"
                                     onclick="window.open('{{ asset('storage/' . $order->image) }}', '_blank')">
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <h2>No Orders Yet</h2>
                <p>You haven't placed any orders yet.</p>
                <a href="{{ route('services') }}" class="btn-primary">Browse Services</a>
            </div>
        @endif
    </main>
</body>
</html>
