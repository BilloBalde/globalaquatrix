<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 - Service Unavailable</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated background shapes */
        body::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -150px;
            left: -150px;
            animation: float 20s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -200px;
            right: -200px;
            animation: float 15s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }

        .container {
            max-width: 600px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '🔧';
            position: absolute;
            font-size: 200px;
            opacity: 0.1;
            bottom: -30px;
            right: -30px;
            transform: rotate(15deg);
        }

        .status-code {
            font-size: 120px;
            font-weight: 800;
            color: white;
            text-shadow: 4px 4px 0 rgba(0, 0, 0, 0.1);
            line-height: 1;
            margin-bottom: 10px;
            position: relative;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .status-text {
            font-size: 28px;
            font-weight: 600;
            color: white;
            letter-spacing: 2px;
        }

        .content {
            padding: 40px;
            text-align: center;
        }

        .icon {
            font-size: 70px;
            margin-bottom: 20px;
            animation: bounce 1s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .message {
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .retry-box {
            background: #f7f7f7;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 4px solid #f5576c;
        }

        .retry-text {
            color: #555;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .countdown {
            font-size: 32px;
            font-weight: 700;
            color: #f5576c;
            margin-bottom: 10px;
        }

        .countdown-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .maintenance-info {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            font-size: 13px;
            color: #999;
        }

        .maintenance-info a {
            color: #667eea;
            text-decoration: none;
        }

        .maintenance-info a:hover {
            text-decoration: underline;
        }

        .social-links {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .social-links a {
            color: #999;
            text-decoration: none;
            font-size: 20px;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: #667eea;
        }

        @media (max-width: 640px) {
            .status-code {
                font-size: 80px;
            }
            
            .status-text {
                font-size: 20px;
            }
            
            .content {
                padding: 30px 20px;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .btn {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="status-code">503</div>
            <div class="status-text">Service Unavailable</div>
        </div>
        
        <div class="content">
            <div class="icon">🔧</div>
            
            <h2>We'll Be Back Soon!</h2>
            
            <div class="message">
                Our servers are currently undergoing scheduled maintenance or experiencing unexpected issues.<br>
                Please bear with us while we work to restore service.
            </div>
            
            <div class="retry-box">
                <div class="retry-text">Auto-refreshing in</div>
                <div class="countdown">
                    <span id="countdown">30</span>
                    <span class="countdown-label">seconds</span>
                </div>
                <div class="retry-text">You can also try refreshing manually</div>
            </div>
            
            <div class="button-group">
                <button class="btn btn-primary" onclick="refreshPage()">
                    🔄 Refresh Now
                </button>
                <a href="/" class="btn btn-secondary">
                    🏠 Return Home
                </a>
            </div>
            
            <div class="maintenance-info">
                <p>Need immediate assistance? <a href="mailto:amadouourydiallo625292136@gmail.com">Contact our support team</a></p>
                <p>Expected resolution time: <strong>Within 30 minutes</strong></p>
            </div>
            
            <div class="social-links">
                <a href="#" target="_blank">📘</a>
                <a href="#" target="_blank">🐦</a>
                <a href="#" target="_blank">📷</a>
                <a href="#" target="_blank">💼</a>
            </div>
        </div>
    </div>

    <script>
        let countdown = 30;
        const countdownElement = document.getElementById('countdown');
        
        function refreshPage() {
            window.location.reload();
        }
        
        function updateCountdown() {
            countdown--;
            countdownElement.textContent = countdown;
            
            if (countdown <= 0) {
                refreshPage();
            }
        }
        
        // Auto-refresh countdown
        setInterval(updateCountdown, 1000);
        
        // Optional: Check server status via AJAX
        async function checkServerStatus() {
            try {
                const response = await fetch(window.location.href, { method: 'HEAD' });
                if (response.ok) {
                    refreshPage();
                }
            } catch (error) {
                // Server still unavailable, do nothing
                console.log('Service still unavailable');
            }
        }
        
        // Check server status every 10 seconds
        setInterval(checkServerStatus, 10000);
    </script>
</body>
</html>