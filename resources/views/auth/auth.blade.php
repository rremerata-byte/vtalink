<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register - VTA LINK PRINTING SERVICES</title>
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
            background: linear-gradient(to bottom, #E0F2F7, #FFFFFF, #FFD700, #FFB6C1);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Header Section */
        .header-container {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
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
            cursor: pointer;
        }

        .nav-links a:hover {
            color: #E94E9F;
        }

        .nav-links a.active {
            color: #E94E9F;
        }

        /* Login Container */
        .auth-container {
            margin-top: 115px;
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .tab-container {
            display: flex;
            background: #f8f9fa;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .tab {
            flex: 1;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            font-weight: 600;
            color: #666;
            transition: all 0.3s ease;
            border: none;
            background: transparent;
        }

        .tab.active {
            color: #E94E9F;
            background: white;
        }

        .tab:hover {
            color: #E94E9F;
        }

        .form-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-section {
            display: none;
        }

        .form-section.active {
            display: flex;
            flex-direction: column;
            gap: 20px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            display: none;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            font-family: Arial, Helvetica, sans-serif;
            background: white;
            color: #333333;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #E94E9F;
        }

        input::placeholder {
            color: #999;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
        }

        .checkbox-group input[type="checkbox"] {
            margin-right: 8px;
            cursor: pointer;
        }

        .checkbox-group label {
            display: block;
            margin: 0;
            font-weight: 400;
            font-size: 14px;
            color: #333;
            cursor: pointer;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            font-family: Arial, Helvetica, sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
            color: #333333;
            border: 1px solid #ddd;
        }

        .submit-btn:hover {
            background: #f5f5f5;
            transform: translateY(-2px);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .separator {
            text-align: center;
            color: #666;
            font-size: 14px;
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
            margin-top: 5px;
        }

        .success-message {
            background: #efe;
            color: #3c3;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .message {
            text-align: center;
            color: #333333;
            font-size: 14px;
            min-height: 20px;
        }

        .forgot-password {
            text-align: right;
            font-size: 14px;
        }

        .forgot-password a {
            color: #333;
            text-decoration: none;
            font-size: 14px;
        }

        .forgot-password a:hover {
            color: #E94E9F;
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .back-home a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
        }

        .back-home a:hover {
            color: #E94E9F;
            text-decoration: underline;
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

            .auth-container {
                margin-top: 150px;
                padding: 30px 20px;
            }
        }

        @media (max-width: 480px) {
            .auth-container {
                padding: 25px;
            }

            .company-name {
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
                    <li><a href="{{ route('about') }}">ABOUT</a></li>
                    <li><a href="{{ route('services') }}">SERVICES</a></li>
                    <li><a href="{{ route('auth') }}" class="active">LOG IN</a></li>
                </ul>
            </nav>
        </header>
    </div>

    <div class="auth-container">
        <!-- Session Status -->
        @if (session('status'))
            <div class="success-message">{{ session('status') }}</div>
        @endif

        <div class="tab-container">
            <div class="tab active" onclick="switchTab('login')">Log in</div>
            <div class="tab" onclick="switchTab('register')">Sign up</div>
        </div>

        <div class="form-container">

            <!-- Login Form -->
            <div id="login-form" class="form-section active">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <input id="login-email" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus autocomplete="username">
                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input id="login-password" type="password" name="password" placeholder="Password" required autocomplete="current-password">
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="checkbox-group">
                        <input id="remember_me" type="checkbox" name="remember">
                        <label for="remember_me">Remember me</label>
                    </div>

                    <button type="submit" class="submit-btn">Log in</button>

                    @if (Route::has('password.request'))
                        <div class="forgot-password">
                            <a href="{{ route('password.request') }}">Forgot your password?</a>
                        </div>
                    @endif

                    <div class="message"></div>
                </form>
            </div>

            <!-- Register Form -->
            <div id="register-form" class="form-section">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <input id="register-name" type="text" name="name" value="{{ old('name') }}" placeholder="Name" required autofocus autocomplete="name">
                        @error('name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input id="register-email" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autocomplete="username">
                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input id="register-password" type="password" name="password" placeholder="Password" required autocomplete="new-password">
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input id="register-password-confirmation" type="password" name="password_confirmation" placeholder="Confirm Password" required autocomplete="new-password">
                        @error('password_confirmation')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="submit-btn">Sign up</button>

                    <div class="message"></div>
                </form>
            </div>

            <div class="back-home">
                <a href="{{ route('home') }}">← Back to Home</a>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            // Update tab styling
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(t => t.classList.remove('active'));
            event.target.classList.add('active');

            // Update form visibility
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');

            if (tab === 'login') {
                loginForm.classList.add('active');
                registerForm.classList.remove('active');
            } else {
                loginForm.classList.remove('active');
                registerForm.classList.add('active');
            }
        }

        // Check for errors and switch to appropriate tab
        @if($errors->has('name') || $errors->has('password_confirmation'))
            switchTab('register');
            document.querySelectorAll('.tab')[1].click();
        @endif
    </script>
</body>
</html>
