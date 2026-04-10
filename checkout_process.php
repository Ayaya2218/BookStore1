<?php
require_once 'config/db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
if($_SESSION['user_role'] == 'admin'){
    header("Location: admin/dashboard.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$address = $_POST['address'];
$payment_method = $_POST['payment_method'];

$payment_proof = null;
if($payment_method == 'QRIS' && isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] == 0){
    $target_dir = "assets/uploads/bukti/";
    if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $file_name = time() . '_' . basename($_FILES['payment_proof']['name']);
    $target_file = $target_dir . $file_name;
    if(move_uploaded_file($_FILES['payment_proof']['tmp_name'], $target_file)){
        $payment_proof = $file_name;
    } else {
        die("Gagal upload bukti pembayaran.");
    }
}

$cart = $pdo->prepare("SELECT books.id, COALESCE(books.flash_sale_price, books.price) as effective_price, cart.quantity 
                       FROM cart JOIN books ON cart.book_id = books.id WHERE cart.user_id = ?");
$cart->execute([$user_id]);
$items = $cart->fetchAll();
if(count($items) == 0){
    header("Location: cart.php");
    exit;
}

$total = 0;
foreach($items as $item){
    $total += $item['effective_price'] * $item['quantity'];
}

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, delivery_address, payment_method, payment_status, payment_proof, status) VALUES (?,?,?,?, 'pending', ?, 'pending')");
    $stmt->execute([$user_id, $total, $address, $payment_method, $payment_proof]);
    $order_id = $pdo->lastInsertId();

    foreach($items as $item){
        $pdo->prepare("INSERT INTO order_items (order_id, book_id, quantity, price) VALUES (?,?,?,?)")
            ->execute([$order_id, $item['id'], $item['quantity'], $item['effective_price']]);
        $pdo->prepare("UPDATE books SET stock = stock - ? WHERE id=?")->execute([$item['quantity'], $item['id']]);
    }
    $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$user_id]);
    $pdo->commit();
    
    $message = ($payment_method == 'COD') ? "Admin akan mengkonfirmasi pesanan COD Anda." : "Bukti pembayaran akan diverifikasi admin.";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Sukses - Toko Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #1a1a1a; font-family: 'Segoe UI', 'Poppins', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .success-container { max-width: 500px; width: 100%; }
        .success-card { background: #2c2c2c; border-radius: 30px; padding: 40px 30px; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .success-icon { font-size: 4rem; color: #e67e22; margin-bottom: 20px; }
        .success-card h2 { color: white; font-weight: 600; margin-bottom: 15px; }
        .success-card p { color: #ddd; margin-bottom: 10px; line-height: 1.5; }
        .order-info { background: #1a1a1a; border-radius: 16px; padding: 15px; margin: 20px 0; }
        .order-info p { margin: 0; color: #e67e22; font-weight: 500; }
        .btn-group-custom { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; margin-top: 10px; }
        .btn-shop, .btn-orders { display: inline-block; padding: 10px 25px; border-radius: 40px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-shop { background: #e67e22; color: white; }
        .btn-shop:hover { background: #d35400; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(230,126,34,0.4); color: white; }
        .btn-orders { background: #3a3a3a; color: white; }
        .btn-orders:hover { background: #4a4a4a; transform: translateY(-2px); color: white; }
        @media (max-width: 480px) { .success-card { padding: 30px 20px; } .btn-group-custom { gap: 10px; } .btn-shop, .btn-orders { padding: 8px 20px; font-size: 0.9rem; } }
    </style>
</head>
<body>
<div class="success-container">
    <div class="success-card">
        <div class="success-icon"><i class="fas fa-check-circle"></i></div>
        <h2>Pesanan Berhasil!</h2>
        <p>Terima kasih telah berbelanja di Toko Buku.</p>
        <div class="order-info">
            <p><i class="fas fa-receipt"></i> Total: Rp <?= number_format($total,0,',','.') ?></p>
            <p><i class="fas fa-truck"></i> Metode: <?= $payment_method == 'COD' ? 'Cash on Delivery' : 'QRIS' ?></p>
        </div>
        <p><?= $message ?></p>
        <div class="btn-group-custom">
            <a href="index.php" class="btn-shop"><i class="fas fa-store"></i> Belanja Lagi</a>
            <a href="my_orders.php" class="btn-orders"><i class="fas fa-list"></i> Lihat Pesanan</a>
        </div>
    </div>
</div>
</body>
</html>
<?php
} catch(Exception $e){
    $pdo->rollBack();
    echo "<div style='background:#1a1a1a; color:#e67e22; padding:20px; text-align:center; min-height:100vh; display:flex; align-items:center; justify-content:center;'>Gagal memproses pesanan: " . $e->getMessage() . "</div>";
}
?>