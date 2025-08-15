<?php
session_start();
require 'db_connect.php';

$user_id = $_SESSION['user_id'];
$game_id = $_POST['game_id'];
$choice = $_POST['choice'];

// Fetch the game
$sql = "SELECT * FROM games WHERE id = ? AND (player1_id = ? OR player2_id = ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $game_id, $user_id, $user_id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();

if (!$game) {
    echo json_encode(['status' => 'error', 'message' => 'Game not found']);
    exit();
}

// Update the player's move
if ($game['player1_id'] == $user_id) {
    $sql = "UPDATE games SET player1_choice = ? WHERE id = ?";
} else {
    $sql = "UPDATE games SET player2_choice = ? WHERE id = ?";
}
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $choice, $game_id);
$stmt->execute();

// Check for winner
if ($game['player1_choice'] && $game['player2_choice']) {
    $winner = null;
    if ($game['player1_choice'] == $game['player2_choice']) {
        $winner = null; // Draw
    } elseif (
        ($game['player1_choice'] == 'rock' && $game['player2_choice'] == 'scissors') ||
        ($game['player1_choice'] == 'paper' && $game['player2_choice'] == 'rock') ||
        ($game['player1_choice'] == 'scissors' && $game['player2_choice'] == 'paper')
    ) {
        $winner = $game['player1_id'];
    } else {
        $winner = $game['player2_id'];
    }

    // Update game with winner
    $sql = "UPDATE games SET winner_id = ?, game_status = 'completed' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $winner, $game_id);
    $stmt->execute();
}

echo json_encode(['status' => 'success']);
?>
