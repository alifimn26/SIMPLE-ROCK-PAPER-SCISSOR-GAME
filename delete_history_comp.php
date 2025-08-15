<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_ids'])) {
    $delete_ids = $_POST['delete_ids'];
    $placeholders = implode(',', array_fill(0, count($delete_ids), '?'));
    $stmt = $pdo->prepare("DELETE FROM game_history WHERE user_id = ? AND id IN ($placeholders)");
    $stmt->execute(array_merge([$user_id], $delete_ids));
    header("Location: history.php");
    exit();
}

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM game_history WHERE user_id = ? AND id = ?");
    $stmt->execute([$user_id, $_GET['id']]);
    header("Location: history.php");
    exit();
}

if (isset($_GET['all']) && $_GET['all'] === 'true') {
    $stmt = $pdo->prepare("DELETE FROM game_history WHERE user_id = ?");
    $stmt->execute([$user_id]);
    header("Location: history.php");
    exit();
}

header("Location: history.php");
exit();
