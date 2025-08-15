<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user details
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
            height: 100vh;
        }

        .dashboard-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
            overflow: hidden;
        }

        .dashboard-container::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border: 5px solid transparent;
            border-image: linear-gradient(135deg, #ff477e, #700dff);
            border-image-slice: 1;
            z-index: 1;
            box-shadow: 0 0 15px rgba(255, 71, 126, 0.5), 0 0 30px rgba(112, 13, 255, 0.5);
            border-radius: 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 15px rgba(255, 71, 126, 0.5), 0 0 30px rgba(112, 13, 255, 0.5);
            }
            50% {
                box-shadow: 0 0 25px rgba(255, 71, 126, 0.8), 0 0 45px rgba(112, 13, 255, 0.8);
            }
        }

        .dashboard-card {
            background: rgba(0, 0, 0, 0.9);
            border-radius: 20px;
            padding: 30px;
            width: 90%;
            max-width: 600px;
            text-align: center;
            box-shadow: 0 0 20px rgba(255, 71, 126, 0.8), 0 0 40px rgba(112, 13, 255, 0.8);
            z-index: 2;
        }

        .profile-picture {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            border: 2px solid #fff;
            box-shadow: 0 0 10px rgba(255, 71, 126, 0.8), 0 0 20px rgba(112, 13, 255, 0.8);
        }

        .btn-custom {
            display: block;
            margin: 10px auto;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #ff477e, #700dff);
            color: white;
            font-size: 1.2rem;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(255, 71, 126, 0.5);
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 71, 126, 0.8);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ff6b6b, #c0392b);
            box-shadow: 0 4px 10px rgba(255, 107, 107, 0.5);
        }

        .btn-danger:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.8);
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-card">
            <!-- Display Profile Picture -->
            <?php if (!empty($user['profile_picture']) && file_exists($user['profile_picture'])): ?>
                <img src="<?= htmlspecialchars($user['profile_picture']) ?>" alt="Profile Picture" class="profile-picture">
            <?php else: ?>
                <img src="default-profile.png" alt="Default Profile" class="profile-picture">
            <?php endif; ?>

            <h1>Welcome, <?= htmlspecialchars($user['username']) ?>!</h1>
            <a href="game.php" class="btn btn-custom">Play Multiplayer</a>
            <a href="game_with_computer.php" class="btn btn-custom">Play with Computer</a>
            <a href="leaderboard.php" class="btn btn-custom">Leaderboard</a>
            <a href="online_history.php" class="btn btn-custom">View Game History</a>
            <a href="profile.php" class="btn btn-custom">View Profile</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</body>
</html>

