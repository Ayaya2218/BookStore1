<?php
require_once 'config/db.php';
// Admin tidak bisa mengakses halaman masukan, redirect ke dashboard admin
if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'){
    header("Location: admin/dashboard.php");
    exit;
}

$success = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $user_id = $_SESSION['user_id'] ?? NULL;
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    if(!empty($name) && !empty($email) && !empty($message)){
        $stmt = $pdo->prepare("INSERT INTO contacts (user_id, name, email, message) VALUES (?,?,?,?)");
        $stmt->execute([$user_id, $name, $email, $message]);
        $success = "Pesan Anda telah terkirim. Terima kasih atas masukannya!";
    } else {
        $error = "Semua bidang harus diisi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masukan - Toko Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #1a1a1a; font-family: 'Segoe UI', 'Poppins', sans-serif; }
        .sidebar { background: #2c2c2c; min-height: 100vh; width: 260px; position: fixed; top: 0; left: 0; z-index: 1000; transition: all 0.3s; box-shadow: 2px 0 15px rgba(0,0,0,0.3); }
        .sidebar .nav-link { color: #ccc; border-radius: 8px; margin: 5px 10px; transition: 0.2s; padding: 10px 15px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #e67e22; color: white; }
        .main-content { margin-left: 260px; padding: 20px 30px; transition: all 0.3s; }
        .menu-toggle { display: none; position: fixed; top: 15px; left: 15px; z-index: 1100; background: #e67e22; color: white; border: none; border-radius: 8px; padding: 8px 12px; }
        @media (max-width: 768px) { .sidebar { left: -260px; } .sidebar.show { left: 0; } .main-content { margin-left: 0; padding: 15px; } .menu-toggle { display: block; } }
        .contact-card { background: #2c2c2c; border-radius: 24px; padding: 30px; box-shadow: 0 15px 30px rgba(0,0,0,0.3); }
        .contact-header { border-bottom: 2px solid #e67e22; padding-bottom: 12px; margin-bottom: 25px; }
        .contact-header h2 { color: #e67e22; font-weight: 600; display: inline-block; background: #1a1a1a; padding: 6px 20px; border-radius: 40px; font-size: 1.5rem; }
        .form-control { background: #1a1a1a; border: 1px solid #3a3a3a; border-radius: 12px; padding: 12px 15px; color: #fff; transition: 0.2s; }
        .form-control:focus { background: #1a1a1a; border-color: #e67e22; box-shadow: 0 0 0 3px rgba(230,126,34,0.2); color: #fff; }
        label { color: #ddd; font-weight: 500; margin-bottom: 8px; }
        .btn-send { background: #e67e22; border: none; border-radius: 40px; padding: 12px; font-weight: bold; font-size: 1rem; transition: 0.3s; width: 100%; }
        .btn-send:hover { background: #d35400; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(230,126,34,0.4); }
        .alert-success { background: #1a3a1a; border: none; color: #2ecc71; border-radius: 12px; }
        .alert-danger { background: #3a1a1a; border: none; color: #e67e22; border-radius: 12px; }
        .info-text { color: #aaa; font-size: 0.85rem; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
<button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="contact-card">
        <div class="contact-header">
            <h2><i class="fas fa-pen"></i> Masukan</h2>
        </div>
        <?php if(isset($success) && $success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" required value="<?= $_SESSION['user_name'] ?? '' ?>" placeholder="Nama Anda">
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required value="<?= $_SESSION['user_email'] ?? '' ?>" placeholder="Email aktif">
            </div>
            <div class="mb-3">
                <label>Pesan / Masukan</label>
                <textarea name="message" class="form-control" rows="5" required placeholder="Tulis pesan atau masukan Anda..."></textarea>
            </div>
            <button type="submit" class="btn-send"><i class="fas fa-paper-plane"></i> Kirim Masukan</button>
        </form>
        <div class="info-text">
            <i class="fas fa-headset"></i> Masukan Anda akan membantu kami meningkatkan pelayanan.
        </div>
    </div>
</div>
<script>
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    menuToggle.addEventListener('click', () => sidebar.classList.toggle('show'));
    document.addEventListener('click', (e) => {
        if(window.innerWidth <= 768 && sidebar.classList.contains('show') && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
            sidebar.classList.remove('show');
        }
    });
</script>
<?php include 'footer.php'; ?>
</body>
</html>