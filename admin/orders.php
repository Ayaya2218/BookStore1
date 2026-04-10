<?php
require_once '../config/db.php';
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

function autoUpdateOrderStatus($pdo) {
    $pdo->exec("UPDATE orders SET status='cancelled' WHERE status='pending' AND order_date < DATE_SUB(NOW(), INTERVAL 3 DAY)");
    $pdo->exec("UPDATE orders SET status='completed' WHERE status='processing' AND order_date < DATE_SUB(NOW(), INTERVAL 5 DAY)");
}
autoUpdateOrderStatus($pdo);

if(isset($_GET['approve_cod'])){
    $id = (int)$_GET['approve_cod'];
    $pdo->prepare("UPDATE orders SET payment_status='approved', status='processing' WHERE id=?")->execute([$id]);
    header("Location: orders.php");
    exit;
}
if(isset($_GET['reject_cod'])){
    $id = (int)$_GET['reject_cod'];
    $pdo->prepare("UPDATE orders SET payment_status='rejected', status='cancelled' WHERE id=?")->execute([$id]);
    header("Location: orders.php");
    exit;
}
if(isset($_GET['approve_qris'])){
    $id = (int)$_GET['approve_qris'];
    $pdo->prepare("UPDATE orders SET payment_status='approved', status='processing' WHERE id=?")->execute([$id]);
    header("Location: orders.php");
    exit;
}
if(isset($_GET['reject_qris'])){
    $id = (int)$_GET['reject_qris'];
    $pdo->prepare("UPDATE orders SET payment_status='rejected', status='cancelled' WHERE id=?")->execute([$id]);
    header("Location: orders.php");
    exit;
}
if(isset($_POST['update_status'])){
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $pdo->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$status, $order_id]);
    header("Location: orders.php");
    exit;
}

$orders = $pdo->query("SELECT orders.*, users.name as user_name FROM orders JOIN users ON orders.user_id=users.id ORDER BY order_date DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f0f2f5; overflow-x: hidden; }
        .sidebar { background: linear-gradient(180deg, #1e2a3a, #0f1724); min-height: 100vh; width: 260px; position: fixed; top: 0; left: 0; z-index: 1000; transition: all 0.3s; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .sidebar .nav-link { color: #e2e8f0; border-radius: 8px; margin: 5px 10px; transition: 0.2s; padding: 10px 15px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #e67e22; color: white; }
        .main-content { margin-left: 260px; padding: 20px 30px; transition: all 0.3s; }
        .menu-toggle { display: none; position: fixed; top: 15px; left: 15px; z-index: 1100; background: #e67e22; color: white; border: none; border-radius: 8px; padding: 8px 12px; }
        @media (max-width: 768px) { .sidebar { left: -260px; } .sidebar.show { left: 0; } .main-content { margin-left: 0; padding: 15px; } .menu-toggle { display: block; } }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; }
        .status-pending { background: #ffc107; color: #000; }
        .status-processing { background: #17a2b8; color: #fff; }
        .status-completed { background: #28a745; color: #fff; }
        .status-cancelled { background: #dc3545; color: #fff; }
    </style>
</head>
<body>
<button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>
<?php include 'sidebar_admin.php'; ?>
<div class="main-content">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <h3><i class="fas fa-shopping-cart"></i> Daftar Pesanan</h3>
            <div class="alert alert-info">Status otomatis: Pending > 3 hari → Cancelled, Processing > 5 hari → Completed</div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr><th>ID</th><th>User</th><th>Total</th><th>Alamat</th><th>Metode</th><th>Status Pesanan</th><th>Status Bayar</th><th>Bukti</th><th>Tanggal</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $o): ?>
                        <tr>
                            <td><?= $o['id'] ?></td>
                            <td><?= htmlspecialchars($o['user_name']) ?></td>
                            <td>Rp <?= number_format($o['total_amount'],0,',','.') ?></td>
                            <td><?= htmlspecialchars(substr($o['delivery_address'],0,50)) ?>...</td>
                            <td><?= $o['payment_method']=='COD' ? '<span class="badge bg-info">COD</span>' : '<span class="badge bg-primary">QRIS</span>' ?></td>
                            <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                            <td>
                                <?php if($o['payment_status']=='pending') echo '<span class="badge bg-warning">Menunggu</span>';
                                elseif($o['payment_status']=='approved') echo '<span class="badge bg-success">Disetujui</span>';
                                else echo '<span class="badge bg-danger">Ditolak</span>'; ?>
                            </td>
                            <td>
                                <?php if($o['payment_method']=='QRIS' && $o['payment_proof']): ?>
                                    <a href="../assets/uploads/bukti/<?= $o['payment_proof'] ?>" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                                <?php else: echo '-'; endif; ?>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($o['order_date'])) ?></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                    <select name="status" class="form-select form-select-sm d-inline w-auto">
                                        <?php foreach(['pending','processing','completed','cancelled'] as $s): ?>
                                            <option value="<?= $s ?>" <?= $o['status']==$s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                </form>
                                <?php if($o['payment_method']=='COD' && $o['payment_status']=='pending'): ?>
                                    <a href="?approve_cod=<?= $o['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Setujui pesanan COD ini?')">Setujui COD</a>
                                    <a href="?reject_cod=<?= $o['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tolak pesanan COD ini?')">Tolak COD</a>
                                <?php endif; ?>
                                <?php if($o['payment_method']=='QRIS' && $o['payment_status']=='pending' && $o['payment_proof']): ?>
                                    <a href="?approve_qris=<?= $o['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Verifikasi bukti pembayaran?')">Verifikasi</a>
                                    <a href="?reject_qris=<?= $o['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tolak bukti pembayaran?')">Tolak</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    menuToggle.addEventListener('click', () => sidebar.classList.toggle('show'));
    document.addEventListener('click', (e) => { if(window.innerWidth <= 768 && sidebar.classList.contains('show') && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) sidebar.classList.remove('show'); });
</script>
</body>
</html>