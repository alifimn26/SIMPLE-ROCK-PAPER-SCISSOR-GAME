<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Initialize $games to an empty array
$games = [];

try {
    // Prepare and execute the query to fetch game history
    $stmt = $pdo->prepare("SELECT * FROM game_history WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $games = $stmt->fetchAll();
} catch (Exception $e) {
    // Handle errors gracefully
    error_log("Error fetching game history: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game History</title>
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

        .history-container {
            width: 90%;
            max-width: 1000px;
            background: rgba(0, 0, 0, 0.9);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(255, 71, 126, 0.8), 0 0 40px rgba(112, 13, 255, 0.8);
            overflow-x: auto; /* Enable horizontal scroll for smaller screens */
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #ff477e;
            text-shadow: 0 0 10px rgba(255, 71, 126, 0.8);
            font-size: 1.8rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 0.85rem;
        }

        th, td {
            padding: 10px;
            text-align: center;
            white-space: nowrap;
        }

        th {
            background: #700dff;
            color: white;
            text-transform: uppercase;
        }

        td {
            background: rgba(255, 255, 255, 0.1);
            color: white;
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
            margin-top: 20px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-custom {
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #ff477e, #700dff);
            color: white;
            font-size: 0.9rem;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(255, 71, 126, 0.5);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-custom:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 71, 126, 0.8);
        }

        .delete-btn {
            background: linear-gradient(135deg, #ff6b6b, #c0392b);
        }

        .delete-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.8);
        }

        .no-history {
            text-align: center;
            font-size: 1rem;
            color: #ff477e;
            margin-top: 10px;
            text-shadow: 0 0 10px rgba(255, 71, 126, 0.8);
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 1.5rem;
            }

            table {
                font-size: 0.75rem;
            }

            .btn-custom {
                font-size: 0.8rem;
                padding: 8px 15px;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.2rem;
            }

            .history-container {
                padding: 10px;
            }

            .btn-custom {
                font-size: 0.75rem;
                padding: 6px 12px;
            }
        }
    </style>
</head>
<body>
    <div class="history-container">
        <h1>Your Game History</h1>
        <form method="POST" action="delete_history_comp.php">
            <table>
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>Date</th>
                        <th>Your Choice</th>
                        <th>Computer's Choice</th>
                        <th>Result</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($games) > 0): ?>
                        <?php foreach ($games as $game): ?>
                            <tr>
                                <td><input type="checkbox" name="delete_ids[]" value="<?= htmlspecialchars($game['id']) ?>"></td>
                                <td><?= htmlspecialchars($game['created_at']) ?></td>
                                <td><?= ucfirst(htmlspecialchars($game['user_choice'])) ?></td>
                                <td><?= ucfirst(htmlspecialchars($game['computer_choice'])) ?></td>
                                <td><?= ucfirst(htmlspecialchars($game['result'])) ?></td>
                                <td>
                                    <a href="delete_history_comp.php?id=<?= htmlspecialchars($game['id']) ?>" class="btn btn-custom delete-btn">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-history">No game history found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="btn-container">
                <button type="submit" class="btn btn-custom delete-btn">Delete Selected</button>
                <a href="delete_history_comp.php?all=true" class="btn btn-custom delete-btn">Delete All</a>
            </div>
        </form>
        <div class="btn-container">
            <a href="game_with_computer.php" class="btn-custom">Back to Game</a>
            <a href="dashboard.php" class="btn-custom">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
