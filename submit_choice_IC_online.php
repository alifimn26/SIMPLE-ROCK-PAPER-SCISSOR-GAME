<?php
session_start();
include 'db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($data['game_id'], $data['player_role'], $data['gesture'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit();
}

$game_id = $data['game_id'];
$player_role = $data['player_role'];
$gesture = $data['gesture'];

try {
    // Update the gesture for the respective player
    $stmt = $pdo->prepare("UPDATE multiplayer_games SET {$player_role}_choice = ? WHERE id = ?");
    $stmt->execute([$gesture, $game_id]);

    // Retrieve the game state
    $stmt = $pdo->prepare("SELECT * FROM multiplayer_games WHERE id = ?");
    $stmt->execute([$game_id]);
    $game = $stmt->fetch();

    if (!$game) {
        http_response_code(404);
        echo json_encode(['error' => 'Game not found']);
        exit();
    }

    // Check if both players have made their choices
    if ($game['player1_choice'] && $game['player2_choice']) {
        $result = null;

        // Determine the game result
        if ($game['player1_choice'] === $game['player2_choice']) {
            $result = "It's a tie!";
        } elseif (
            ($game['player1_choice'] === 'rock' && $game['player2_choice'] === 'scissors') ||
            ($game['player1_choice'] === 'paper' && $game['player2_choice'] === 'rock') ||
            ($game['player1_choice'] === 'scissors' && $game['player2_choice'] === 'paper')
        ) {
            $result = 'Player 1 wins!';
        } else {
            $result = 'Player 2 wins!';
        }

        // Update the game result
        $stmt = $pdo->prepare("UPDATE multiplayer_games SET result = ? WHERE id = ?");
        $stmt->execute([$result, $game_id]);

        // Save the game history for both players
        $stmt = $pdo->prepare("
            INSERT INTO game_history (user_id, opponent_id, user_choice, opponent_choice, result, created_at)
            VALUES (?, ?, ?, ?, ?, NOW()), (?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $game['player1_id'], $game['player2_id'], $game['player1_choice'], $game['player2_choice'], $result,
            $game['player2_id'], $game['player1_id'], $game['player2_choice'], $game['player1_choice'], $result
        ]);
    }

    echo json_encode(['message' => 'Gesture saved successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit();
}
