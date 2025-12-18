<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - VTA LINK PRINTING SERVICES</title>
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

        .order-history-link, .logout-link-btn, .contact-link-btn {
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

        .order-history-link:hover, .logout-link-btn:hover, .contact-link-btn:hover {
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
            background: linear-gradient(to bottom, 
                #ea2083,
                #c0deec,
                #fffafa,
                #ffda1d
            );
            padding: 60px 40px;
            min-height: calc(100vh - 115px);
            display: flex;
            align-items: flex-start;
            justify-content: center;
        }

        .contact-container {
            max-width: 900px;
            width: 100%;
        }

        .contact-title {
            font-size: 42px;
            font-weight: bold;
            color: #333333;
            text-align: center;
            margin-bottom: 15px;
        }

        .title-underline {
            width: 100px;
            height: 4px;
            background-color: #E94E9F;
            margin: 0 auto 40px;
        }

        .contact-info-section {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .section-subtitle {
            font-size: 28px;
            font-weight: bold;
            color: #333333;
            margin-bottom: 20px;
        }

        /* Contact Form Styles */
        .contact-form-section {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-size: 15px;
            font-weight: 600;
            color: #333333;
        }

        .required {
            color: #E94E9F;
        }

        .form-group input,
        .form-group textarea {
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #E94E9F;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            background: #E94E9F;
            color: white;
            padding: 14px 40px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            align-self: flex-start;
        }

        .submit-btn:hover {
            background: #d63d8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(233, 78, 159, 0.3);
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 20px;
        }

        .alert-error li {
            margin: 5px 0;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 10px 0;
        }

        .contact-icon {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
            color: #333333;
            margin-top: 2px;
        }

        .contact-icon svg {
            width: 100%;
            height: 100%;
        }

        .contact-text {
            font-size: 16px;
            color: #333333;
            line-height: 1.6;
            flex: 1;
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
                jus-content {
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
            .contact-link-btn {
                width: 100%;
                justify-content: center;
            }

            .main-content {
                padding: 40px 20px;
            }

            .contact-title {
                font-size: 32px;
                margin-bottom: 15px;
            }

            .contact-info-section {
                padding: 30px 20px;
            }

            .contact-form-section {
                padding: 30px 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .contact-item {
                flex-direction: column;
                gap: 10px;
            }

            .contact-icon {
                margin-top: 0;
            }
        }

        @media (max-width: 480px) {
            .contact-title {
                font-size: 28px;
            }

            .contact-text {
                font-size: 14px;
            }

            .contact-info-section {
                padding: 25px 15px;
            }

            .contact-form-section {
                padding: 25px 15px;
            }
        }
    </style>
</head>
<body>
    <       </div>
            <div class="header-right">
                <div class="search-section">
                    <input type="text" class="search-bar" placeholder="Search">
                </div>
                <nav class="header-nav">
                    @auth
                        <a href="{{ route('explore.services') }}" class="order-history-link" style="background: #007bff; box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);">🏠 Home</a>
                        <a href="{{ route('order.history') }}" class="order-history-link">📦 Order History</a>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="logout-link-btn">🚪 Logout</button>
                        </form>
                    @else
                        <a href="{{ route('home') }}" class="order-history-link" style="background: #007bff; box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);">🏠 Home</a>
                        <a href="{{ route('auth') }}" class="contact-link-btn">🔑 Login</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="contact-container">
            <h1 class="contact-title">Contact Us</h1>
            <div class="title-underline"></div>
            
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Contact Form -->
            <div class="contact-form-section">
                <h2 class="section-subtitle">Send us a Message</h2>
                <form method="POST" action="{{ route('contact.store') }}" class="contact-form">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Your Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Your Email <span class="required">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject (Select from your orders)</label>
                        <select id="subject" name="subject" style="padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; font-family: inherit; transition: border-color 0.3s ease; width: 100%; background: white;">
                            <option value="">-- Select a service from your orders (Optional) --</option>
                            @foreach($orders as $order)
                                <option value="Order #{{ $order->id }} - {{ $order->service_name }}" {{ old('subject') == "Order #{$order->id} - {$order->service_name}" ? 'selected' : '' }}>
                                    Order #{{ $order->id }} - {{ $order->service_name }} ({{ $order->created_at->format('M d, Y') }})
                                </option>
                            @endforeach
                            <option value="General Inquiry" {{ old('subject') == 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                            <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Message <span class="required">*</span></label>
                        <textarea id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
            
            <div class="contact-info-section">
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" fill="none"/>
                            <text x="10" y="14" text-anchor="middle" font-size="12" font-weight="bold" fill="currentColor">i</text>
                        </svg>
                    </div>
                    <span class="contact-text">Local Business</span>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 2C6.13 2 3 5.13 3 9c0 5.25 7 9 7 9s7-3.75 7-9c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S8.62 6.5 10 6.5 12.5 7.62 12.5 9 11.38 11.5 10 11.5z" fill="currentColor"/>
                        </svg>
                    </div>
                    <span class="contact-text">077 Rizal St. infront prov'l grandstand, Surigao City, Philippines</span>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 3.5C2 2.67 2.67 2 3.5 2h3C7.33 2 8 2.67 8 3.5v3C8 7.33 7.33 8 6.5 8h-3C2.67 8 2 7.33 2 6.5v-3zM2 13.5C2 12.67 2.67 12 3.5 12h3C7.33 12 8 12.67 8 13.5v3C8 17.33 7.33 18 6.5 18h-3C2.67 18 2 17.33 2 16.5v-3zM12 3.5C12 2.67 12.67 2 13.5 2h3C17.33 2 18 2.67 18 3.5v3C18 7.33 17.33 8 16.5 8h-3C12.67 8 12 7.33 12 6.5v-3zM12 13.5c0-.83.67-1.5 1.5-1.5h3c.83 0 1.5.67 1.5 1.5v3c0 .83-.67 1.5-1.5 1.5h-3c-.83 0-1.5-.67-1.5-1.5v-3z" fill="currentColor"/>
                        </svg>
                    </div>
                    <span class="contact-text">0977 308 1894</span>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 5l8 5 8-5M2 5l0 10 8 5 8-5V5" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <span class="contact-text">vtalink15@gmail.com</span>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="2" fill="none"/>
                            <path d="M10 6v4l3 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <span class="contact-text">Open Now</span>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2" fill="none"/>
                            <text x="10" y="15" text-anchor="middle" font-size="14" font-weight="bold" fill="currentColor">$</text>
                        </svg>
                    </div>
                    <span class="contact-text">Price Range - $$</span>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
