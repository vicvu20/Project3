<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$user_id    = (int)$_SESSION['user_id'];
$gridSize   = isset($data['gridSize']) ? (int)$data['gridSize'] : 4;
$moves      = isset($data['moves']) ? (int)$data['moves'] : 0;
$time       = isset($data['time']) ? (int)$data['time'] : 0;
$difficulty = isset($data['difficulty']) ? $data['difficulty'] : 'Normal';
$magicUsed  = isset($data['magicHints']) ? (int)$data['magicHints'] : 0;

$achievement = isset($data['achievement']) ? $data['achievement'] : 'None';
$gift        = isset($data['gift']) ? $data['gift'] : 'None';

$difficulty_esc  = mysqli_real_escape_string($conn, $difficulty);
$achievement_esc = mysqli_real_escape_string($conn, $achievement);
$gift_esc        = mysqli_real_escape_string($conn, $gift);

$sql = "INSERT INTO game_sessions
        (user_id, grid_size, moves, time_seconds, difficulty_level, used_magic_hints, achievement_badge, gift_name)
        VALUES
        ($user_id, $gridSize, $moves, $time, '$difficulty_esc', $magicUsed, '$achievement_esc', '$gift_esc')";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode([
        'success' => false,
        'message' => mysqli_error($conn)
    ]);
    exit;
}

echo json_encode(['success' => true]);
?>
