<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$game_id = isset($_SESSION['current_game_id']) ? $_SESSION['current_game_id'] : null;
$player_role = null;

try {
    if (!$game_id) {
        // Matchmaking logic: Find an open game
        $stmt = $pdo->query("SELECT * FROM multiplayer_games WHERE player2_id IS NULL AND result IS NULL LIMIT 1");
        $open_game = $stmt->fetch();

        if ($open_game) {
            // Join as player2
            $game_id = $open_game['id'];
            $stmt = $pdo->prepare("UPDATE multiplayer_games SET player2_id = ? WHERE id = ?");
            $stmt->execute([$user_id, $game_id]);
            $player_role = 'player2';
        } else {
            // Create a new game as player1
            $stmt = $pdo->prepare("INSERT INTO multiplayer_games (player1_id) VALUES (?)");
            $stmt->execute([$user_id]);
            $game_id = $pdo->lastInsertId();
            $player_role = 'player1';
        }

        $_SESSION['current_game_id'] = $game_id;
    }

    // Fetch game data
    $stmt = $pdo->prepare("SELECT * FROM multiplayer_games WHERE id = ?");
    $stmt->execute([$game_id]);
    $game = $stmt->fetch();

    if ($game) {
        $player_role = ($game['player1_id'] == $user_id) ? 'player1' : 'player2';
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rock Paper Scissors - Multiplayer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/handpose"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs-backend-wasm"></script>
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
            min-height: 100vh;
        }

        h1 {
            margin-bottom: 20px;
            color: #ff477e;
        }

        .rules-container {
            margin: 20px;
            padding: 15px;
            background: rgba(0, 0, 0, 0.8);
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255, 71, 126, 0.6);
            text-align: left;
            max-width: 700px;
        }

        .rules-container ul {
            list-style: none;
            padding: 0;
        }

        .rules-container ul li {
            margin: 8px 0;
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
            justify-content: center;
            gap: 10px;
        }

        .btn-custom {
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #ff477e, #700dff);
            color: white;
            text-transform: uppercase;
        }

        .btn-custom:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 71, 126, 0.8);
        }
    </style>
</head>
<body>
    <h1>Rock Paper Scissors - Multiplayer</h1>
    <div class="rules-container">
        <h2>How to Play</h2>
        <ul>
            <li><strong>Rock</strong> ✊ beats Scissors ✌️</li>
            <li><strong>Paper</strong> ✋ beats Rock ✊</li>
            <li><strong>Scissors</strong> ✌️ beats Paper ✋</li>
            <li>Make your gesture in front of the camera.</li>
        </ul>
    </div>

    <canvas id="canvas"></canvas>
    <div id="result"></div>
    <div class="btn-container">
        <a href="dashboard.php" class="btn-custom">Back to Dashboard</a>
    </div>

    <script>
        const gameId = <?= json_encode($game_id) ?>;
        const playerRole = <?= json_encode($player_role) ?>;
        const backendUrl = 'save_multiplayer_choice.php';

        async function setupCamera() {
            const video = document.createElement('video');
            video.autoplay = true;
            video.playsInline = true;

            const stream = await navigator.mediaDevices.getUserMedia({
                video: { width: 640, height: 480 },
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

            const processFrame = async () => {
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                const predictions = await model.estimateHands(video);

                if (predictions.length > 0) {
                    const gesture = identifyGesture(predictions[0].landmarks);
                    if (gesture) {
                        await saveGesture(gesture);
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

            const distance = (p1, p2) =>
                Math.sqrt(Math.pow(p1[0] - p2[0], 2) + Math.pow(p1[1] - p2[1], 2));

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

        async function saveGesture(gesture) {
            try {
                const response = await fetch(backendUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        game_id: gameId,
                        player_role: playerRole,
                        gesture: gesture,
                    }),
                });

                const data = await response.json();
                if (!response.ok) {
                    console.error('Failed to save gesture:', data.error);
                } else {
                    console.log('Gesture saved:', data.message);
                }
            } catch (error) {
                console.error('Error saving gesture:', error);
            }
        }

        detectGestures();
    </script>
</body>
</html>

