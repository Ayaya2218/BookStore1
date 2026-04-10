<?php
require_once 'config/db.php';
// Jika admin login, redirect ke dashboard admin
if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'){
    header("Location: admin/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Toko Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #1a1a1a;
            font-family: 'Segoe UI', 'Poppins', sans-serif;
        }
        /* Sidebar styling */
        .sidebar {
            background: #2c2c2c;
            min-height: 100vh;
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s;
            box-shadow: 2px 0 15px rgba(0,0,0,0.3);
        }
        .sidebar .nav-link {
            color: #ccc;
            border-radius: 8px;
            margin: 5px 10px;
            transition: 0.2s;
            padding: 10px 15px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #e67e22;
            color: white;
        }
        /* Main content */
        .main-content {
            margin-left: 260px;
            padding: 20px 30px;
            transition: all 0.3s;
        }
        /* Mobile toggle */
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
            .sidebar { left: -260px; }
            .sidebar.show { left: 0; }
            .main-content { margin-left: 0; padding: 15px; }
            .menu-toggle { display: block; }
        }
        /* About Card */
        .about-card {
            background: #2c2c2c;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            margin-bottom: 30px;
        }
        .about-header {
            border-bottom: 2px solid #e67e22;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .about-header h2 {
            color: #e67e22;
            font-weight: 600;
            display: inline-block;
            background: #1a1a1a;
            padding: 8px 20px;
            border-radius: 40px;
        }
        .about-text {
            color: #ddd;
            line-height: 1.6;
        }
        .about-text p {
            margin-bottom: 15px;
        }
        .mission-vision {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin: 30px 0;
        }
        .mv-card {
            background: #1a1a1a;
            border-radius: 20px;
            padding: 20px;
            flex: 1;
            text-align: center;
            transition: 0.3s;
        }
        .mv-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(230,126,34,0.2);
        }
        .mv-card i {
            font-size: 2.5rem;
            color: #e67e22;
            margin-bottom: 15px;
        }
        .mv-card h4 {
            color: #e67e22;
            margin-bottom: 10px;
        }
        .mv-card p {
            color: #aaa;
            font-size: 0.9rem;
        }
        .contact-info {
            background: #1a1a1a;
            border-radius: 20px;
            padding: 20px;
            margin-top: 20px;
        }
        .contact-info h4 {
            color: #e67e22;
            margin-bottom: 15px;
        }
        .contact-info p {
            color: #ddd;
            margin-bottom: 8px;
        }
        .contact-info i {
            color: #e67e22;
            width: 30px;
            margin-right: 10px;
        }
        .btn-shop {
            background: #e67e22;
            border-radius: 40px;
            padding: 10px 25px;
            color: white;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            transition: 0.3s;
        }
        .btn-shop:hover {
            background: #d35400;
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="about-card">
        <div class="about-header">
            <h2><i class="fas fa-info-circle"></i> Tentang Toko Buku</h2>
        </div>
        <div class="about-text">
            <p><strong>Toko Buku</strong> adalah platform jual beli buku online yang berdiri sejak 2025. Kami berkomitmen menyediakan berbagai macam buku berkualitas dari penulis dalam dan luar negeri dengan harga terbaik.</p>
            <p>Didirikan oleh sekelompok pecinta buku, kami ingin memudahkan masyarakat Indonesia dalam mengakses ilmu pengetahuan melalui buku. Kami percaya bahwa membaca adalah jendela dunia, dan setiap orang berhak mendapatkan akses ke buku-buku berkualitas.</p>
        </div>

        <div class="mission-vision">
            <div class="mv-card">
                <i class="fas fa-eye"></i>
                <h4>Visi</h4>
                <p>Menjadi toko buku online terpercaya yang mendukung literasi dan pendidikan di Indonesia.</p>
            </div>
            <div class="mv-card">
                <i class="fas fa-bullseye"></i>
                <h4>Misi</h4>
                <p>Menyediakan koleksi buku yang lengkap, pelayanan cepat, dan harga bersaing untuk semua kalangan.</p>
            </div>
        </div>

        <div class="contact-info">
            <h4><i class="fas fa-address-card"></i> Hubungi Kami</h4>
            <p><i class="fas fa-map-marker-alt"></i> Jalan Buku No. 123, Jakarta Pusat, Indonesia</p>
            <p><i class="fas fa-phone"></i> (021) 1234 5678</p>
            <p><i class="fas fa-envelope"></i> cs@tokobuku.com</p>
            <p><i class="fas fa-clock"></i> Senin - Jumat: 09.00 - 17.00</p>
        </div>

        <div class="text-center">
            <a href="index.php" class="btn-shop"><i class="fas fa-store"></i> Mulai Belanja</a>
        </div>
    </div>
</div>

<script>
    // Toggle sidebar mobile
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    if(menuToggle && sidebar) {
        menuToggle.addEventListener('click', () => sidebar.classList.toggle('show'));
        document.addEventListener('click', (e) => {
            if(window.innerWidth <= 768 && sidebar.classList.contains('show') && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    }
</script>
<?php include 'footer.php'; ?>
</body>
</html>