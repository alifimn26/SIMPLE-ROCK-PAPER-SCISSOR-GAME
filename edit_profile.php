<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle account deletion
    if (isset($_POST['delete_account'])) {
        try {
            // Nullify and mark active games as canceled
            $stmt = $pdo->prepare("
                UPDATE multiplayer_games 
                SET player1_id = IF(player1_id = ?, NULL, player1_id), 
                    player2_id = IF(player2_id = ?, NULL, player2_id), 
                    result = 'Game canceled due to player deletion' 
                WHERE player1_id = ? OR player2_id = ?");
            $stmt->execute([$user_id, $user_id, $user_id, $user_id]);

            // Delete user's game history
            $stmt = $pdo->prepare("DELETE FROM game_history WHERE user_id = ?");
            $stmt->execute([$user_id]);

            // Delete profile picture file
            if (!empty($user['profile_picture']) && file_exists($user['profile_picture'])) {
                unlink($user['profile_picture']);
            }

            // Delete the user account
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);

            session_destroy(); // Log the user out
            header("Location: login.php");
            exit();
        } catch (Exception $e) {
            $error = "Error deleting your account: " . $e->getMessage();
        }
    } 
    // Handle profile update
    else {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $telephone = $_POST['telephone'];
        $profilePicture = $user['profile_picture'];

        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
            $fileName = $_FILES['profile_picture']['name'];
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array(strtolower($fileExtension), $allowedExtensions)) {
                $newFileName = uniqid('profile_', true) . '.' . $fileExtension;
                $uploadDir = __DIR__ . '/uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $newFilePath = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $newFilePath)) {
                    // Delete old profile picture
                    if (!empty($user['profile_picture']) && file_exists($user['profile_picture'])) {
                        unlink($user['profile_picture']);
                    }
                    $profilePicture = 'uploads/' . $newFileName;
                } else {
                    $error = "Failed to upload profile picture.";
                }
            } else {
                $error = "Invalid file type. Allowed: JPG, PNG, GIF.";
            }
        }

        if (empty($error)) {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, telephone = ?, profile_picture = ? WHERE id = ?");
            if ($stmt->execute([$username, $email, $telephone, $profilePicture, $user_id])) {
                $success = "Profile updated successfully!";
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch();
            } else {
                $error = "Failed to update profile.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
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
            background: linear-gradient(135deg, #1e1e2f, #3a3a6a);
            color: white;
            font-family: 'Press Start 2P', cursive;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .edit-profile-card {
            background: rgba(0, 0, 0, 0.9);
            border-radius: 15px;
            padding: 30px;
            width: 400px;
            box-shadow: 0 0 20px rgba(255, 71, 126, 0.8);
        }

        h3 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #ff477e;
            text-shadow: 0 0 10px rgba(255, 71, 126, 0.8);
            text-align: center;
        }

        .btn-standard {
            width: 100%;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(255, 71, 126, 0.5);
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #700dff, #ff477e);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ff6b6b, #c0392b);
            color: white;
        }

        .btn-custom-back {
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            color: white;
            text-align: center;
        }

        .btn-standard:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(255, 71, 126, 0.8);
        }

        .back-button {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="edit-profile-card">
        <h3>Edit Profile</h3>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <form action="edit_profile.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" class="form-control" id="username" value="<?= htmlspecialchars($user['username']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" id="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="telephone" class="form-label">Telephone</label>
                <input type="text" name="telephone" class="form-control" id="telephone" value="<?= htmlspecialchars($user['telephone']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="profile_picture" class="form-label">Profile Picture</label>
                <input type="file" name="profile_picture" class="form-control" id="profile_picture">
                <?php if (!empty($user['profile_picture'])): ?>
                    <img src="<?= htmlspecialchars($user['profile_picture']) ?>" class="img-thumbnail mt-2" alt="Profile Picture">
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary btn-standard mb-3">Save Changes</button>
        </form>
        <form action="edit_profile.php" method="POST">
            <button type="submit" name="delete_account" class="btn btn-danger btn-standard" onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">Delete Account</button>
        </form>
        <div class="back-button">
            <a href="dashboard.php" class="btn btn-custom-back btn-standard">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
