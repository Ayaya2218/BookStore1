<?php
require_once 'config/db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO chat_messages (from_user_id, to_user_id, message) VALUES (?, ?, ?)");
    $stmt->execute([1, 2, $_POST['msg']]);
    echo "OK";
    exit;
}
?>
<form method="POST">
    <input name="msg">
    <button type="submit">Kirim</button>
</form>