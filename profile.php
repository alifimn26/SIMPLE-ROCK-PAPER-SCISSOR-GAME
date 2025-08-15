<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT username, email, telephone, profile_picture FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo "User not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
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
            position: relative;
            overflow: hidden;
        }

        /* Background Glowing Border */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border: 10px solid transparent;
            border-image: linear-gradient(135deg, #ff477e, #700dff);
            border-image-slice: 1;
            z-index: -1;
            box-shadow: 0 0 20px rgba(255, 71, 126, 0.8), 0 0 40px rgba(112, 13, 255, 0.8);
            animation: glow 2s infinite;
        }

        /* Card Glowing Border */
        .profile-card {
            background: rgba(0, 0, 0, 0.9);
            border-radius: 20px;
            padding: 30px;
            width: 400px;
            text-align: center;
            box-shadow: 0 0 20px rgba(255, 71, 126, 0.8), 0 0 40px rgba(112, 13, 255, 0.8);
            position: relative;
        }

        .profile-card::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            border-radius: 25px;
            border: 3px solid rgba(255, 71, 126, 0.5);
            box-shadow: 0 0 20px rgba(255, 71, 126, 0.8), 0 0 40px rgba(112, 13, 255, 0.8);
            z-index: -1;
            animation: glow 2s infinite;
        }

        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(255, 71, 126, 0.8), 0 0 40px rgba(112, 13, 255, 0.8);
            }
            50% {
                box-shadow: 0 0 30px rgba(255, 71, 126, 1), 0 0 50px rgba(112, 13, 255, 1);
            }
        }

        .profile-picture {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
            border: 3px solid white;
            box-shadow: 0 0 15px rgba(255, 71, 126, 0.8), 0 0 30px rgba(112, 13, 255, 0.8);
        }

        .btn-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-custom {
            width: 200px;
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #ff477e, #700dff);
            color: white;
            font-size: 1rem;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(255, 71, 126, 0.5);
            transition: all 0.3s ease;
            text-align: center;
        }

        .btn-custom:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 71, 126, 0.8);
        }

        h2 {
            margin-bottom: 15px;
            font-size: 1.8rem;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.8);
        }

        p {
            font-size: 1rem;
            text-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>
    <div class="profile-card">
        <?php if ($user['profile_picture']): ?>
            <img src="<?= htmlspecialchars($user['profile_picture']) ?>" alt="Profile Picture" class="profile-picture">
        <?php else: ?>
            <img src="default-profile.png" alt="Default Profile Picture" class="profile-picture">
        <?php endif; ?>

        <h2><?= htmlspecialchars($user['username']) ?></h2>
        <p>Email: <?= htmlspecialchars($user['email']) ?></p>
        <p>Telephone: <?= htmlspecialchars($user['telephone']) ?></p>

        <div class="btn-container">
            <a href="edit_profile.php" class="btn btn-custom">Edit Profile</a>
            <a href="dashboard.php" class="btn btn-custom">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
