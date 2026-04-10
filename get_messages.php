<?php
require_once 'config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$other_id = isset($_GET['other_id']) ? (int)$_GET['other_id'] : 0;
$last_id = isset($_GET['last_id']) ? (int)$_GET['last_id'] : 0;

if ($other_id <= 0) {
    echo json_encode(['error' => 'Invalid other_id']);
    exit;
}

$sql = "SELECT * FROM chat_messages 
        WHERE ((from_user_id = ? AND to_user_id = ?) OR (from_user_id = ? AND to_user_id = ?))
        AND id > ?
        ORDER BY created_at ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id, $other_id, $other_id, $user_id, $last_id]);
$messages = $stmt->fetchAll();

echo json_encode(['success' => true, 'messages' => $messages]);
?>