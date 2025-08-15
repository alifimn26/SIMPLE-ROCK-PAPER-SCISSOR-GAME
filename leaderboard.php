<?php
session_start();
include 'db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch leaderboard data from multiplayer_games
try {
    $stmt = $pdo->prepare("
        SELECT 
            u.id AS user_id,
            u.username,
            SUM(CASE WHEN g.result = 'You Win!' AND g.player1_id = u.id THEN 1 
                     WHEN g.result = 'You Lose!' AND g.player2_id = u.id THEN 1 ELSE 0 END) AS wins,
            SUM(CASE WHEN g.result = 'You Lose!' AND g.player1_id = u.id THEN 1 
                     WHEN g.result = 'You Win!' AND g.player2_id = u.id THEN 1 ELSE 0 END) AS losses,
            SUM(CASE WHEN g.result = 'Draw' THEN 1 ELSE 0 END) AS ties
        FROM multiplayer_games g
        INNER JOIN users u
        ON u.id = g.player1_id OR u.id = g.player2_id
        GROUP BY u.id
        ORDER BY wins DESC, losses ASC, ties DESC
        LIMIT 10
    ");
    $stmt->execute();
    $leaderboard = $stmt->fetchAll();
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
    <title>Leaderboard</title>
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
            background: linear-gradient(135deg, #1e1e2f, #3a3a6a);
            color: white;
            font-family: 'Press Start 2P', cursive;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
        }

        .leaderboard-container {
            width: 90%;
            max-width: 800px;
            background: rgba(0, 0, 0, 0.9);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(255, 71, 126, 0.8), 0 0 40px rgba(112, 13, 255, 0.8);
        }

        h1 {
            margin-bottom: 20px;
            color: #ff477e;
            text-shadow: 0 0 10px rgba(255, 71, 126, 0.8);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 0.85rem;
            color: white;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        th {
            background: #700dff;
            text-transform: uppercase;
        }

        tr:hover {
            background: rgba(255, 71, 126, 0.3);
        }

        .btn-container {
            margin-top: 20px;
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
    <div class="leaderboard-container">
        <h1>Leaderboard</h1>
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Username</th>
                    <th>Wins</th>
                    <th>Losses</th>
                    <th>Ties</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($leaderboard)): ?>
                    <?php foreach ($leaderboard as $index => $player): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($player['username']) ?></td>
                            <td><?= $player['wins'] ?></td>
                            <td><?= $player['losses'] ?></td>
                            <td><?= $player['ties'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No players yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <div class="btn-container">
            <a href="dashboard.php" class="btn-custom">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
