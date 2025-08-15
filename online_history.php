<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle deletion request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_game_id'])) {
    $delete_game_id = $_POST['delete_game_id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM multiplayer_games WHERE id = ? AND (player1_id = ? OR player2_id = ?)");
        $stmt->execute([$delete_game_id, $user_id, $user_id]);

        // Refresh the page to reflect changes
        header("Location: online_history.php");
        exit();
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        exit();
    }
}

try {
    $stmt = $pdo->prepare("
        SELECT id, 
               player1_id, 
               player2_id, 
               player1_choice, 
               player2_choice, 
               result, 
               created_at 
        FROM multiplayer_games
        WHERE player1_id = ? OR player2_id = ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$user_id, $user_id]);
    $games = $stmt->fetchAll();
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
    <title>Online Game History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        }

        .history-container {
            width: 90%;
            max-width: 1000px;
            background: rgba(0, 0, 0, 0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(255, 71, 126, 0.8), 0 0 40px rgba(112, 13, 255, 0.8);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #ff477e;
            text-shadow: 0 0 10px rgba(255, 71, 126, 0.8);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 15px;
            text-align: center;
        }

        th {
            background: #700dff;
            color: white;
            text-transform: uppercase;
            font-size: 1rem;
        }

        td {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 0.9rem;
        }

        td:first-child, th:first-child {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        td:last-child, th:last-child {
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        tr:hover {
            background: rgba(255, 71, 126, 0.3);
            transition: all 0.3s ease;
        }

        .btn-container {
            text-align: center;
            margin-top: 30px;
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
            display: inline-block;
            text-decoration: none;
        }

        .btn-custom:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 71, 126, 0.8);
        }

        .delete-btn {
            background: linear-gradient(135deg, #ff6b6b, #c0392b);
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 50px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .delete-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 0 15px rgba(255, 107, 107, 0.7);
        }

        .no-history {
            text-align: center;
            font-size: 1.2rem;
            color: #ff477e;
            margin-top: 20px;
            text-shadow: 0 0 10px rgba(255, 71, 126, 0.8);
        }
    </style>
</head>
<body>
    <div class="history-container">
        <h1>Your Online Game History</h1>
        <?php if (count($games) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Game ID</th>
                        <th>Your Role</th>
                        <th>Your Choice</th>
                        <th>Opponent's Choice</th>
                        <th>Result</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($games as $game): ?>
                        <?php
                        $is_player1 = $game['player1_id'] == $user_id;
                        $your_choice = $is_player1 ? $game['player1_choice'] : $game['player2_choice'];
                        $opponent_choice = $is_player1 ? $game['player2_choice'] : $game['player1_choice'];
                        $role = $is_player1 ? 'Player 1' : 'Player 2';
                        $result = $game['result'];

                        if ($result === 'Player 1 wins') {
                            $result = $is_player1 ? 'You Win' : 'You Lose';
                        } elseif ($result === 'Player 2 wins') {
                            $result = $is_player1 ? 'You Lose' : 'You Win';
                        }
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($game['id']) ?></td>
                            <td><?= htmlspecialchars($role) ?></td>
                            <td><?= htmlspecialchars($your_choice) ?></td>
                            <td><?= htmlspecialchars($opponent_choice) ?></td>
                            <td><?= htmlspecialchars($result) ?></td>
                            <td><?= htmlspecialchars($game['created_at']) ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this game?');">
                                    <input type="hidden" name="delete_game_id" value="<?= htmlspecialchars($game['id']) ?>">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-history">No games played yet.</p>
        <?php endif; ?>
        <div class="btn-container">
            <a href="dashboard.php" class="btn-custom">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
