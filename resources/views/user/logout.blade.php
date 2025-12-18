<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out - VTA LINK PRINTING SERVICES</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logout-container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 60px 80px;
            text-align: center;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            max-width: 500px;
            width: 90%;
        }

        .wave-emoji {
            font-size: 60px;
            margin-bottom: 20px;
            display: block;
        }

        .logout-title {
            font-size: 32px;
            font-weight: bold;
            color: #333333;
            margin-bottom: 15px;
            font-family: 'Times New Roman', serif;
        }

        .logout-message {
            font-size: 16px;
            color: #666666;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .button-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .logout-button {
            background-color: #ffffff;
            border: 2px solid #333333;
            border-radius: 30px;
            padding: 15px 30px;
            font-size: 16px;
            font-weight: 600;
            color: #333333;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-family: Arial, Helvetica, sans-serif;
        }

        .logout-button:hover {
            background-color: #333333;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .logout-button.primary {
            background-color: #333333;
            color: #ffffff;
        }

        .logout-button.primary:hover {
            background-color: #555555;
        }

        @media (max-width: 768px) {
            .logout-container {
                padding: 40px 30px;
            }

            .wave-emoji {
                font-size: 50px;
            }

            .logout-title {
                font-size: 26px;
            }

            .logout-message {
                font-size: 14px;
            }

            .logout-button {
                padding: 12px 25px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <span class="wave-emoji">👋</span>
        <h1 class="logout-title">Logging Out...</h1>
        <p class="logout-message">
            Thank you for using VTA Link Printing Services. We hope to see you again soon!
        </p>
        <div class="button-container">
            <form method="POST" action="{{ route('logout') }}" style="width: 100%;">
                @csrf
                <button type="submit" class="logout-button primary" style="width: 100%; border: none;">
                    Log Out Now
                </button>
            </form>
            <a href="{{ route('home') }}" class="logout-button">Return to Home</a>
        </div>
    </div>

    <script>
        // Animate logout process
        document.addEventListener('DOMContentLoaded', function() {
            const waveEmoji = document.querySelector('.wave-emoji');
            const logoutTitle = document.querySelector('.logout-title');
            const logoutContainer = document.querySelector('.logout-container');
            
            // Animate container
            logoutContainer.style.opacity = '0';
            logoutContainer.style.transform = 'scale(0.9)';
            setTimeout(() => {
                logoutContainer.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                logoutContainer.style.opacity = '1';
                logoutContainer.style.transform = 'scale(1)';
            }, 100);
            
            // Animate wave emoji
            if (waveEmoji) {
                setInterval(() => {
                    waveEmoji.style.transform = 'rotate(20deg)';
                    setTimeout(() => {
                        waveEmoji.style.transform = 'rotate(-20deg)';
                    }, 200);
                    setTimeout(() => {
                        waveEmoji.style.transform = 'rotate(0deg)';
                    }, 400);
                }, 1500);
                waveEmoji.style.transition = 'transform 0.2s ease';
            }
        });
    </script>
</body>
</html>
