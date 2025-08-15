<?php
session_start();
include 'db_connect.php';

// Ensure the user is authenticated
if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// Check if the request is valid
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (isset($data['user_choice'], $data['computer_choice'], $data['result'])) {
        $user_id = $_SESSION['user_id'];
        $user_choice = $data['user_choice'];
        $computer_choice = $data['computer_choice'];
        $result = $data['result'];

        try {
            // Insert the game result into the database
            $stmt = $pdo->prepare("
                INSERT INTO game_history (user_id, user_choice, computer_choice, result, created_at) 
                VALUES (?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$user_id, $user_choice, $computer_choice, $result]);

            // Respond with success
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            // Log the error
            error_log("Database error: " . $e->getMessage());
            http_response_code(500); // Internal Server Error
            echo json_encode(['error' => 'Failed to save game result']);
        }
    } else {
        http_response_code(400); // Bad Request
        echo json_encode(['error' => 'Invalid input']);
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['error' => 'Invalid request method']);
}
?>
