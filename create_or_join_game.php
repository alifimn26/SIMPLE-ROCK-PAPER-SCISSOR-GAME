<?php
session_start();
require 'db_connect.php';

$user_id = $_SESSION['user_id'];

// Check if the user is already in a game
$sql = "SELECT * FROM games WHERE (player1_id = ? OR player2_id = ?) AND game_status = 'waiting'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // User is already in a game
    $game = $result->fetch_assoc();
    echo json_encode(['status' => 'success', 'game_id' => $game['id']]);
} else {
    // Check for an available game
    $sql = "SELECT * FROM games WHERE player2_id IS NULL AND game_status = 'waiting' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Join an existing game
        $game = $result->fetch_assoc();
        $sql = "UPDATE games SET player2_id = ?, game_status = 'in_progress' WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $game['id']);
        $stmt->execute();
        echo json_encode(['status' => 'success', 'game_id' => $game['id']]);
    } else {
        // Create a new game
        $sql = "INSERT INTO games (player1_id) VALUES (?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        echo json_encode(['status' => 'success', 'game_id' => $stmt->insert_id]);
    }
}
?>
