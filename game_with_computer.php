<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rock Paper Scissors - Play with Computer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/handpose"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs-backend-wasm"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const backgroundMusic = new Audio('/rockpaperscissor_new/sounds/stumble_guys.mp3');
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
            background: linear-gradient(135deg, #1e1e2f, #3a3a6a);
            color: white;
            font-family: 'Press Start 2P', cursive;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            min-height: 100vh;
        }

        h1 {
            margin-bottom: 20px;
            color: #ff477e;
            text-shadow: 0 0 10px rgba(255, 71, 126, 0.8);
        }

        .rules-card {
            background: rgba(0, 0, 0, 0.9);
            border-radius: 15px;
            padding: 20px;
            max-width: 400px;
            margin: 20px auto;
            box-shadow: 0 0 15px rgba(255, 71, 126, 0.8), 0 0 25px rgba(112, 13, 255, 0.8);
        }

        .rules-card h2 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #ff477e;
        }

        .rules-card ul {
            list-style: none;
            padding: 0;
            text-align: left;
        }

        .rules-card ul li {
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .rules-card ul li strong {
            color: #ff477e;
        }

        #canvas {
            border: 5px solid white;
            border-radius: 10px;
            width: 640px;
            height: 480px;
            margin-top: 20px;
            box-shadow: 0 0 15px rgba(255, 71, 126, 0.8), 0 0 25px rgba(112, 13, 255, 0.8);
        }

        .btn-container {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        .btn-custom {
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #ff477e, #700dff);
            color: white;
            font-size: 1rem;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(255, 71, 126, 0.5);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-custom:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 71, 126, 0.8);
        }
    </style>
</head>

<body>
    <h1>Rock Paper Scissors</h1>

    <div class="rules-card">
        <h2>How to Play</h2>
        <ul>
            <li><strong>Rock ✊</strong> beats <strong>Scissors ✌️</strong></li>
            <li><strong>Paper ✋</strong> beats <strong>Rock ✊</strong></li>
            <li><strong>Scissors ✌️</strong> beats <strong>Paper ✋</strong></li>
            <li>If both players choose the same gesture, it's a <strong>tie</strong>.</li>
        </ul>
        <p style="margin-top: 10px; font-size: 0.9rem;">Make your gesture in front of the camera. The game will detect
            your move and determine the result.</p>
    </div>

    <canvas id="canvas"></canvas>
    <div id="result" style="margin-top: 20px; font-size: 1.2rem;"></div>

    <div class="btn-container">
        <button id="restart" class="btn-custom">Restart</button>
        <a href="dashboard.php" class="btn-custom">Back to Dashboard</a>
        <a href="history.php" class="btn-custom">View Game History</a>
    </div>

    <script>
        const computerChoices = ['rock', 'paper', 'scissors'];
        let lastGestureTime = 0;

        async function setupCamera() {
            const video = document.createElement('video');
            video.autoplay = true;
            video.playsInline = true;

            const stream = await navigator.mediaDevices.getUserMedia({
                video: { width: 640, height: 480 }
            });
            video.srcObject = stream;

            return new Promise((resolve) => {
                video.onloadedmetadata = () => resolve(video);
            });
        }

        async function detectGestures() {
            await tf.setBackend('wasm');
            const model = await handpose.load();
            const video = await setupCamera();
            const canvas = document.getElementById('canvas');
            const ctx = canvas.getContext('2d');

            video.play();

            canvas.width = 640;
            canvas.height = 480;

            const resultDiv = document.getElementById('result');
            resultDiv.textContent = "Show your gesture (rock ✊, paper ✋, scissors ✌️)";

            const processFrame = async () => {
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                const predictions = await model.estimateHands(video);

                if (predictions.length > 0) {
                    const userGesture = identifyGesture(predictions[0].landmarks);
                    if (userGesture && Date.now() - lastGestureTime > 2000) {
                        lastGestureTime = Date.now();
                        playGame(userGesture);
                    }
                }

                requestAnimationFrame(processFrame);
            };

            processFrame();
        }

        function identifyGesture(landmarks) {
            const [thumb, index, middle, ring, pinky] = [
                landmarks[4],
                landmarks[8],
                landmarks[12],
                landmarks[16],
                landmarks[20],
            ];

            const distance = (p1, p2) => Math.sqrt(Math.pow(p1[0] - p2[0], 2) + Math.pow(p1[1] - p2[1], 2));

            const indexExtended = distance(index, landmarks[5]) > 50;
            const middleExtended = distance(middle, landmarks[9]) > 50;
            const ringExtended = distance(ring, landmarks[13]) > 50;
            const pinkyExtended = distance(pinky, landmarks[17]) > 50;

            if (!indexExtended && !middleExtended && !ringExtended && !pinkyExtended) {
                return 'rock';
            }

            if (indexExtended && middleExtended && ringExtended && pinkyExtended) {
                return 'paper';
            }

            if (indexExtended && middleExtended && !ringExtended && !pinkyExtended) {
                return 'scissors';
            }

            return null;
        }

        async function playGame(userGesture) {
            const computerGesture = computerChoices[Math.floor(Math.random() * computerChoices.length)];
            const resultDiv = document.getElementById('result');

            let outcome;
            if (userGesture === computerGesture) {
                outcome = "Draw";
            } else if (
                (userGesture === 'rock' && computerGesture === 'scissors') ||
                (userGesture === 'paper' && computerGesture === 'rock') ||
                (userGesture === 'scissors' && computerGesture === 'paper')
            ) {
                outcome = "Win";
            } else {
                outcome = "Lose";
            }

            resultDiv.textContent = `You chose ${userGesture.toUpperCase()} - Computer chose ${computerGesture.toUpperCase()} | ${outcome}`;

            // Save the result to the database
            await saveGameHistory(userGesture, computerGesture, outcome);
        }

        async function saveGameHistory(userChoice, computerChoice, result) {
            try {
                const response = await fetch('save_game_history.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        user_choice: userChoice,
                        computer_choice: computerChoice,
                        result: result,
                    }),
                });

                const data = await response.json();
                if (!response.ok) {
                    console.error('Failed to save game history:', data.error);
                } else {
                    console.log('Game history saved successfully:', data.message);
                }
            } catch (error) {
                console.error('Error saving game history:', error);
            }
        }

        document.getElementById('restart').addEventListener('click', () => {
            location.reload();
        });

        detectGestures();
    </script>
</body>

</html>