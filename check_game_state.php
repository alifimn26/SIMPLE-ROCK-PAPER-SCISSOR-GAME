<?php
session_start();
require 'db_connect.php';

$game_id = $_GET['game_id'];

$sql = "SELECT * FROM games WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $game_id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();

echo json_encode($game);
?>