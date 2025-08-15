<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_GET['game_id']) || !isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Invalid request']);
    exit();
}

$game_id = $_GET['game_id'];
$user_id = $_SESSION['user_id'];

try {
    // Fetch game details
    $stmt = $pdo->prepare("SELECT * FROM multiplayer_games WHERE id = ?");
    $stmt->execute([$game_id]);
    $game = $stmt->fetch();

    if (!$game) {
        echo json_encode(['error' => 'Game not found']);
        exit();
    }

    // Determine player role
    $player_role = null;
    if ($game['player1_id'] == $user_id) {
        $player_role = 'player1';
    } elseif ($game['player2_id'] == $user_id) {
        $player_role = 'player2';
    }

    if (!$player_role) {
        echo json_encode(['error' => 'Unauthorized access to this game']);
        exit();
    }

    // Fetch player choices
    $your_choice = ($player_role === 'player1') ? $game['player1_choice'] : $game['player2_choice'];
    $opponent_choice = ($player_role === 'player1') ? $game['player2_choice'] : $game['player1_choice'];
    $game_result = $game['result'];

    // Determine game result if both players have made choices and result is not yet set
    if (!$game_result && $game['player1_choice'] && $game['player2_choice']) {
        if ($game['player1_choice'] === $game['player2_choice']) {
            $game_result = 'Draw';
        } elseif (
            ($game['player1_choice'] === 'rock' && $game['player2_choice'] === 'scissors') ||
            ($game['player1_choice'] === 'paper' && $game['player2_choice'] === 'rock') ||
            ($game['player1_choice'] === 'scissors' && $game['player2_choice'] === 'paper')
        ) {
            $game_result = 'Player 1 wins';
        } else {
            $game_result = 'Player 2 wins';
        }

        // Update the game result in the database
        $stmt = $pdo->prepare("UPDATE multiplayer_games SET result = ? WHERE id = ?");
        $stmt->execute([$game_result, $game_id]);
    }

    // Return game status
    echo json_encode([
        'game_id' => $game_id,
        'your_choice' => $your_choice,
        'opponent_choice' => $opponent_choice,
        'result' => $game_result,
    ]);
} catch (Exception $e) {
    echo json_encode(['error' => 'Error fetching game status: ' . $e->getMessage()]);
    exit();
}
