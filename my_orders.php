<?php
require_once 'config/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user'){
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$orders->execute([$user_id]);
$orders = $orders->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pesanan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f0f2f5; }
        .sidebar { background-color: #212529; min-height: 100vh; width: 260px; position: fixed; top: 0; left: 0; z-index: 1000; transition: all 0.3s; }
        .sidebar .nav-link { color: #fff; border-radius: 8px; margin: 5px 10px; transition: 0.2s; }
        .sidebar .nav-link:hover { background-color: #e67e22; color: #fff; }
        .sidebar .nav-link.active { background-color: #e67e22; color: #fff; }
        .main-content { margin-left: 260px; padding: 20px 30px; transition: all 0.3s; }
        .menu-toggle { display: none; position: fixed; top: 15px; left: 15px; z-index: 1100; background: #e67e22; color: white; border: none; border-radius: 8px; padding: 8px 12px; }
        @media (max-width: 768px) { .sidebar { left: -260px; } .sidebar.show { left: 0; } .main-content { margin-left: 0; padding: 15px; } .menu-toggle { display: block; } }
        .order-card { background: white; border-radius: 16px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
<button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <h2>Pesanan Saya</h2>
    <?php if(empty($orders)): ?>
        <p>Belum ada pesanan.</p>
    <?php else: ?>
        <?php foreach($orders as $o): ?>
        <div class="order-card">
            <div class="d-flex justify-content-between">
                <strong>Order #<?= $o['id'] ?></strong>
                <span><?= date('d/m/Y H:i', strtotime($o['order_date'])) ?></span>
            </div>
            <p>Total: Rp <?= number_format($o['total_amount'],0,',','.') ?></p>
            <p>Alamat: <?= htmlspecialchars($o['delivery_address']) ?></p>
            <p>Status Pesanan: 
                <?php 
                $status_label = '';
                switch($o['status']){
                    case 'pending': $status_label = '<span class="badge bg-warning">Pending</span>'; break;
                    case 'processing': $status_label = '<span class="badge bg-info">Diproses</span>'; break;
                    case 'completed': $status_label = '<span class="badge bg-success">Selesai</span>'; break;
                    case 'cancelled': $status_label = '<span class="badge bg-danger">Dibatalkan</span>'; break;
                    default: $status_label = $o['status'];
                }
                echo $status_label;
                ?>
            </p>
            <p>Status Pembayaran: 
                <?php 
                if($o['payment_status'] == 'pending') echo '<span class="badge bg-warning">Menunggu Verifikasi</span>';
                elseif($o['payment_status'] == 'approved') echo '<span class="badge bg-success">Disetujui</span>';
                elseif($o['payment_status'] == 'rejected') echo '<span class="badge bg-danger">Ditolak</span>';
                else echo '<span class="badge bg-secondary">'.$o['payment_status'].'</span>';
                ?>
            </p>
            <?php if($o['payment_method'] == 'QRIS' && $o['payment_proof']): ?>
                <a href="assets/uploads/bukti/<?= $o['payment_proof'] ?>" target="_blank" class="btn btn-sm btn-info">Lihat Bukti</a>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>