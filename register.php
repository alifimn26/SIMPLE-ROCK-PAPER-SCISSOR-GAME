<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    // Handle profile picture upload
    $profilePicture = '';
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
        $fileName = $_FILES['profile_picture']['name'];
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array(strtolower($fileExtension), $allowedExtensions)) {
            $newFileName = uniqid('profile_', true) . '.' . $fileExtension;
            $uploadDir = __DIR__ . '/uploads/';
            
            // Ensure the directory exists
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true); // Create the directory if it doesn't exist
            }

            $profilePicture = $uploadDir . $newFileName;

            // Attempt to move the uploaded file
            if (!move_uploaded_file($fileTmpPath, $profilePicture)) {
                $error = "Failed to upload profile picture. Please check directory permissions.";
            }
        } else {
            $error = "Invalid file type for profile picture. Only JPG, PNG, and GIF are allowed.";
        }
    }

    if (!isset($error)) {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email, telephone, profile_picture) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$username, $password, $email, $telephone, $profilePicture])) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
        .card {
            background: rgba(0, 0, 0, 0.9);
            border-radius: 20px;
            padding: 30px;
            width: 400px;
            text-align: center;
            box-shadow: 0 0 20px rgba(255, 71, 126, 0.8), 0 0 40px rgba(112, 13, 255, 0.8);
            position: relative;
        }

        .card::before {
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

        .form-label {
            font-size: 1rem;
            color: #ff477e;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid #ff477e;
            box-shadow: none;
        }

        .btn-primary, .btn-back {
            display: block;
            margin-top: 20px;
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #ff477e, #700dff);
            color: white;
            font-size: 1rem;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(255, 71, 126, 0.5);
            transition: all 0.3s ease;
        }

        .btn-primary:hover, .btn-back:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 71, 126, 0.8);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card mx-auto">
            <h3 class="text-center">Register</h3>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form action="register.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" id="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="email" required>
                </div>
                <div class="mb-3">
                    <label for="telephone" class="form-label">Telephone</label>
                    <input type="text" name="telephone" class="form-control" id="telephone" required>
                </div>
                <div class="mb-3">
                    <label for="profile_picture" class="form-label">Profile Picture</label>
                    <input type="file" name="profile_picture" class="form-control" id="profile_picture">
                </div>
                <button type="submit" class="btn btn-primary w-100">Register</button>
                <a href="login.php" class="btn btn-back w-100">Back</a>
            </form>
        </div>
    </div>
</body>
</html>
