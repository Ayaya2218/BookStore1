<?php
require_once 'config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$from_id = $_SESSION['user_id'];
$to_id = isset($_POST['to_id']) ? (int)$_POST['to_id'] : 0;
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if ($to_id <= 0 || $message === '') {
    echo json_encode(['error' => 'Invalid data']);
    exit;
}

try {
    $sql = "INSERT INTO chat_messages (from_user_id, to_user_id, message) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$from_id, $to_id, $message]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>