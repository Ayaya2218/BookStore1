<?php
require_once '../config/db.php';
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalBooks = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalPendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
$totalMessages = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status='unread'")->fetchColumn();
$totalIncome = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status='completed' OR payment_status='approved'")->fetchColumn();
$totalIncomeFormatted = number_format($totalIncome ?? 0, 0, ',', '.');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .main-content {
            margin-left: 260px;
            padding: 20px 30px;
            transition: all 0.3s;
        }
        .menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            .menu-toggle {
                display: block;
            }
        }
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
            border-left: 5px solid #e67e22;
            height: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .stat-icon {
            font-size: 2.5rem;
            color: #e67e22;
        }
        .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
            color: #2c3e50;
            line-height: 1.2;
        }
        .stat-label {
            color: #7f8c8d;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .welcome-card {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            border-radius: 20px;
            padding: 25px;
            color: white;
            margin-bottom: 30px;
        }
        @media (max-width: 768px) {
            .stat-number {
                font-size: 1.4rem;
            }
            .stat-icon {
                font-size: 2rem;
            }
            .stat-card {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
<button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>

<?php include 'sidebar_admin.php'; ?>

<div class="main-content">
    <div class="welcome-card">
        <h3><i class="fas fa-user-shield"></i> Selamat Datang, <?= htmlspecialchars($_SESSION['user_name']) ?></h3>
        <p>Kelola toko buku Anda dengan mudah melalui panel admin ini.</p>
    </div>
    <div class="row g-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div>
                    <div class="stat-number"><?= number_format($totalUsers) ?></div>
                    <div class="stat-label">Total User</div>
                </div>
                <div class="stat-icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div>
                    <div class="stat-number"><?= number_format($totalBooks) ?></div>
                    <div class="stat-label">Total Buku</div>
                </div>
                <div class="stat-icon"><i class="fas fa-book"></i></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div>
                    <div class="stat-number"><?= number_format($totalOrders) ?></div>
                    <div class="stat-label">Total Pesanan</div>
                </div>
                <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div>
                    <div class="stat-number"><?= number_format($totalPendingOrders) ?></div>
                    <div class="stat-label">Pesanan Pending</div>
                </div>
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div>
                    <div class="stat-number"><?= number_format($totalMessages) ?></div>
                    <div class="stat-label">Pesan Belum Dibaca</div>
                </div>
                <div class="stat-icon"><i class="fas fa-envelope"></i></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div>
                    <div class="stat-number">Rp <?= $totalIncomeFormatted ?></div>
                    <div class="stat-label">Pendapatan</div>
                </div>
                <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
            </div>
        </div>
    </div>
</div>

<script>
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', () => sidebar.classList.toggle('show'));
        // Tutup sidebar saat klik di luar (mobile)
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768 && sidebar.classList.contains('show') && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    }
</script>
</body>
</html>