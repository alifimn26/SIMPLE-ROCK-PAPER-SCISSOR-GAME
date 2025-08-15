<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loading...</title>
    <script>
   document.addEventListener("DOMContentLoaded", function () {
    const backgroundMusic = new Audio('/rockpaperscissor/sounds/stumble_guys.mp3');
    backgroundMusic.loop = true;
    backgroundMusic.volume = 0.3;
    // Attempt autoplay
    backgroundMusic.play().catch(() => {
        console.log('Autoplay blocked. Waiting for user interaction...');
        document.body.addEventListener('click', function () {
            backgroundMusic.play().then(() => {
                console.log('Background music playing after interaction.');
            }).catch(error => {
                console.error('Error playing background music:', error);
            });
        }, { once: true });
    });
});


    </script>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #1e1e2f, #3a3a6a);
            font-family: 'Press Start 2P', cursive;
            color: white;
            overflow: hidden;
        }

        .loading-container {
            text-align: center;
            position: relative;
        }

        .loading-icon {
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, #ff477e, #700dff);
            border-radius: 50%;
            animation: pulse 1.5s infinite;
            position: relative;
        }

        .loading-icon::before, .loading-icon::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 5px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: rotate 2s linear infinite;
        }

        .loading-icon::before {
            width: 120px;
            height: 120px;
        }

        .loading-icon::after {
            width: 180px;
            height: 180px;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        @keyframes rotate {
            0% {
                transform: translate(-50%, -50%) rotate(0deg);
            }
            100% {
                transform: translate(-50%, -50%) rotate(360deg);
            }
        }

        .loading-text {
            margin-top: 20px;
            font-size: 1.2rem;
            text-transform: uppercase;
            color: #ff477e;
            letter-spacing: 3px;
            animation: blink 1.5s infinite;
        }

        .dot {
            display: inline-block;
            animation: fade 1.5s infinite;
        }

        .dot:nth-child(2) {
            animation-delay: 0.3s;
        }

        .dot:nth-child(3) {
            animation-delay: 0.6s;
        }

        @keyframes blink {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        @keyframes fade {
            0%, 100% {
                opacity: 0.3;
            }
            50% {
                opacity: 1;
            }
        }
    </style>
    <meta http-equiv="refresh" content="3; url=dashboard.php">
</head>
<body>
    <div class="loading-container">
        <div class="loading-icon"></div>
        <div class="loading-text">Loading<span class="dot">.</span><span class="dot">.</span><span class="dot">.</span></div>
    </div>
</body>
</html>
