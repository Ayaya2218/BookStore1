<?php
require_once 'config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}
$user_id = $_SESSION['user_id'];
$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
if ($cart_id <= 0) {
    echo json_encode(['error' => 'Invalid cart ID']);
    exit;
}
// Verifikasi kepemilikan
$check = $pdo->prepare("SELECT id FROM cart WHERE id = ? AND user_id = ?");
$check->execute([$cart_id, $user_id]);
if ($check->rowCount() == 0) {
    echo json_encode(['error' => 'Cart item not found']);
    exit;
}
if ($quantity <= 0) {
    $pdo->prepare("DELETE FROM cart WHERE id = ?")->execute([$cart_id]);
} else {
    $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$quantity, $cart_id]);
}
// Hitung ulang total dengan harga efektif
$stmt = $pdo->prepare("SELECT SUM(COALESCE(books.flash_sale_price, books.price) * cart.quantity) as total 
                       FROM cart JOIN books ON cart.book_id = books.id WHERE cart.user_id = ?");
$stmt->execute([$user_id]);
$total = $stmt->fetchColumn();
$formatted_total = number_format($total ?: 0, 0, ',', '.');
$subtotal = null;
if ($quantity > 0) {
    $sub_stmt = $pdo->prepare("SELECT COALESCE(books.flash_sale_price, books.price) * cart.quantity as subtotal 
                               FROM cart JOIN books ON cart.book_id = books.id WHERE cart.id = ?");
    $sub_stmt->execute([$cart_id]);
    $subtotal = $sub_stmt->fetchColumn();
    $formatted_subtotal = number_format($subtotal, 0, ',', '.');
}
echo json_encode([
    'success' => true,
    'total' => $formatted_total,
    'cart_id' => $cart_id,
    'quantity' => $quantity,
    'subtotal' => $formatted_subtotal ?? null
]);
?>