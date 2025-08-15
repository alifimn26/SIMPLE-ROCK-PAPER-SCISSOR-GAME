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
$your_choice = null;
$opponent_choice = null;
$game_result = null;

try {
    if ($game_id) {
        $stmt = $pdo->prepare("SELECT * FROM multiplayer_games WHERE id = ?");
        $stmt->execute([$game_id]);
        $current_game = $stmt->fetch();

        if ($current_game) {
            $player_role = ($current_game['player1_id'] == $user_id) ? 'player1' : 'player2';
            $your_choice = ($player_role === 'player1') ? $current_game['player1_choice'] : $current_game['player2_choice'];
            $opponent_choice = ($player_role === 'player1') ? $current_game['player2_choice'] : $current_game['player1_choice'];
            $game_result = $current_game['result'];
        } else {
            unset($_SESSION['current_game_id']);
        }
    }

    if (!$game_id) {
        $stmt = $pdo->query("SELECT * FROM multiplayer_games WHERE player2_id IS NULL AND result IS NULL LIMIT 1");
        $open_game = $stmt->fetch();

        if ($open_game) {
            $game_id = $open_game['id'];
            $stmt = $pdo->prepare("UPDATE multiplayer_games SET player2_id = ? WHERE id = ?");
            $stmt->execute([$user_id, $game_id]);
            $player_role = 'player2';
        } else {
            $stmt = $pdo->prepare("INSERT INTO multiplayer_games (player1_id) VALUES (?)");
            $stmt->execute([$user_id]);
            $game_id = $pdo->lastInsertId();
            $player_role = 'player1';
        }

        $_SESSION['current_game_id'] = $game_id;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['choice']) && !$your_choice) {
        $choice = $_POST['choice'];

        if ($player_role === 'player1') {
            $stmt = $pdo->prepare("UPDATE multiplayer_games SET player1_choice = ? WHERE id = ?");
            $stmt->execute([$choice, $game_id]);
        } elseif ($player_role === 'player2') {
            $stmt = $pdo->prepare("UPDATE multiplayer_games SET player2_choice = ? WHERE id = ?");
            $stmt->execute([$choice, $game_id]);
        }

        $stmt = $pdo->prepare("SELECT * FROM multiplayer_games WHERE id = ?");
        $stmt->execute([$game_id]);
        $game = $stmt->fetch();

        if ($game['player1_choice'] && $game['player2_choice']) {
            $player1_choice = $game['player1_choice'];
            $player2_choice = $game['player2_choice'];

            if ($player1_choice === $player2_choice) {
                $game_result = "It's a tie!";
            } elseif (
                ($player1_choice === 'rock' && $player2_choice === 'scissors') ||
                ($player1_choice === 'paper' && $player2_choice === 'rock') ||
                ($player1_choice === 'scissors' && $player2_choice === 'paper')
            ) {
                $game_result = 'Player 1 wins!';
            } else {
                $game_result = 'Player 2 wins!';
            }

            $stmt = $pdo->prepare("UPDATE multiplayer_games SET result = ? WHERE id = ?");
            $stmt->execute([$game_result, $game_id]);
        }

        header("Location: game.php");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['play_again'])) {
        unset($_SESSION['current_game_id']);
        header("Location: game.php");
        exit();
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
            background: #1e1e2f;
            color: white;
            font-family: 'Press Start 2P', cursive;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            overflow: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border: 15px solid transparent;
            border-image: linear-gradient(135deg, #ff477e, #700dff) 1;
            animation: borderGlow 2s infinite;
            z-index: -1;
        }

        @keyframes borderGlow {
            0% {
                box-shadow: 0 0 10px #ff477e, 0 0 20px #700dff;
            }

            50% {
                box-shadow: 0 0 20px #ff477e, 0 0 40px #700dff;
            }

            100% {
                box-shadow: 0 0 10px #ff477e, 0 0 20px #700dff;
            }
        }

        h1 {
            margin-bottom: 20px;
            color: #ff477e;
            text-shadow: 0 0 10px rgba(255, 71, 126, 0.8);
        }

        .rules-container {
            margin: 20px;
            padding: 15px;
            /* Reduced padding */
            background: rgba(0, 0, 0, 0.8);
            border-radius: 10px;
            /* Reduced border radius */
            box-shadow: 0 0 15px rgba(255, 71, 126, 0.6);
            /* Slightly lighter shadow */
            text-align: left;
            max-width: 700px;
            /* Reduced max width */
        }

        .rules-container h2 {
            color: #ff477e;
            text-shadow: 0 0 5px rgba(255, 71, 126, 0.8);
            font-size: 1.3rem;
            /* Reduced font size */
        }

        .rules-container ul {
            list-style: none;
            padding-left: 0;
        }

        .rules-container ul li {
            margin: 8px 0;
            /* Reduced margin */
            font-size: 0.9rem;
            /* Reduced font size */
        }

        .choices-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }

        .choice {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .choice:hover {
            transform: scale(1.2);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
        }

        .choice img {
            width: 60px;
            height: 60px;
        }

        .btn-container {
            margin-top: 20px;
        }

        .btn-custom {
            margin: 10px;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #ff477e, #700dff);
            color: white;
            font-size: 1rem;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(255, 71, 126, 0.5);
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 71, 126, 0.8);
        }
    </style>
    <script>
        // Auto-refresh the page every 4 seconds
        setInterval(() => {
            location.reload();
        }, 4000);
    </script>
</head>

<body>
    <h1>Rock Paper Scissors - Multiplayer</h1>

    <div class="rules-container">
        <h2>How to Play</h2>
        <ul>
            <li><strong>Rock</strong> ✊ beats Scissors ✌️</li>
            <li><strong>Paper</strong> ✋ beats Rock ✊</li>
            <li><strong>Scissors</strong> ✌️ beats Paper ✋</li>
            <li>If both players choose the same gesture, it's a <strong>tie</strong>.</li>
            <li>Make your choice by clicking on the buttons below. The game will automatically update when both players
                make their choices.</li>
        </ul>
    </div>

    <div id="game-container">
        <?php if ($game_id): ?>
            <div>
                <p>Game ID: <strong><?= htmlspecialchars($game_id) ?></strong></p>
                <p>Your choice: <strong><?= htmlspecialchars($your_choice) ?: 'Waiting for your move...' ?></strong></p>
                <p>
                    Opponent's choice: <strong>
                        <?= $game_result ? htmlspecialchars($opponent_choice) : 'Hidden until the game is concluded.' ?>
                    </strong>
                </p>
                <p id="result">Result: <strong><?= htmlspecialchars($game_result ?: 'Waiting for result...') ?></strong></p>
            </div>

            <?php if (!$your_choice && !$game_result): ?>
                <div class="choices-container">
                    <form method="POST">
                        <button type="submit" name="choice" value="rock" class="choice">
                            <img src="images/rock.png" alt="Rock">
                        </button>
                        <button type="submit" name="choice" value="paper" class="choice">
                            <img src="images/paper.png" alt="Paper">
                        </button>
                        <button type="submit" name="choice" value="scissors" class="choice">
                            <img src="images/scissors.png" alt="Scissors">
                        </button>
                    </form>
                </div>
            <?php endif; ?>

            <?php if ($game_result): ?>
                <div class="btn-container">
                    <form method="POST">
                        <button type="submit" name="play_again" class="btn-custom">Play Again</button>
                    </form>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <p>Searching for a match...</p>
        <?php endif; ?>

        <div class="btn-container">
            <a href="dashboard.php" class="btn-custom">Back to Dashboard</a>
            <a href="online_history.php" class="btn-custom">View Online Game History</a>
        </div>
    </div>
</body>

</html>