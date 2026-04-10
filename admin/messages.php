<?php
require_once '../config/db.php';
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}
if(isset($_GET['mark_read'])){
    $id = (int)$_GET['mark_read'];
    $pdo->prepare("UPDATE contacts SET status='read' WHERE id=?")->execute([$id]);
    header("Location: messages.php");
    exit;
}
$messages = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pesan Customer</title>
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
    </style>
</head>
<body>
<button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>
<?php include 'sidebar_admin.php'; ?>
<div class="main-content">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <h3><i class="fas fa-envelope"></i> Pesan dari Customer</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Nama</th><th>Email</th><th>Pesan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($messages as $m): ?>
                        <tr>
                            <td><?= $m['id'] ?></td>
                            <td><?= htmlspecialchars($m['name']) ?></td>
                            <td><?= htmlspecialchars($m['email']) ?></td>
                            <td><?= nl2br(htmlspecialchars($m['message'])) ?></td>
                            <td><?= $m['created_at'] ?></td>
                            <td><?= $m['status']=='unread' ? '<span class="badge bg-danger">Belum dibaca</span>' : '<span class="badge bg-secondary">Dibaca</span>' ?></td>
                            <td>
                                <?php if($m['status'] == 'unread'): ?>
                                    <a href="?mark_read=<?= $m['id'] ?>" class="btn btn-sm btn-success">Tandai Dibaca</a>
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