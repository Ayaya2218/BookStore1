<?php
// sidebar.php - Menu vertikal untuk semua pengunjung
$isLoggedIn = isset($_SESSION['user_id']);
$isUser = $isLoggedIn && $_SESSION['user_role'] == 'user';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar" id="sidebar">
    <div class="p-3">
        <h4 class="text-center text-white mb-4"> Toko Buku</h4>
        <hr class="bg-secondary">
        <ul class="nav nav-pills flex-column">
            <li class="nav-item mb-2">
                <a href="index.php" class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Beranda
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="about.php" class="nav-link <?= $currentPage == 'about.php' ? 'active' : '' ?>">
                    <i class="fas fa-info-circle"></i> About Us
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="contact.php" class="nav-link <?= $currentPage == 'contact.php' ? 'active' : '' ?>">
                    <i class="fas fa-pen"></i> Masukan
                </a>
            </li>
            
            <?php if($isUser): ?>
                <li class="nav-item mb-2">
                    <a href="cart.php" class="nav-link <?= $currentPage == 'cart.php' ? 'active' : '' ?>">
                        <i class="fas fa-shopping-cart"></i> Keranjang
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="chat.php" class="nav-link <?= $currentPage == 'chat.php' ? 'active' : '' ?>">
                        <i class="fas fa-comment-dots"></i> Chat Admin
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="my_orders.php" class="nav-link <?= $currentPage == 'my_orders.php' ? 'active' : '' ?>">
                        <i class="fas fa-truck"></i> Pesanan Saya
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <a href="logout.php" class="nav-link text-danger">
                        <i class="fas fa-sign-out-alt"></i> Log Out (<?= htmlspecialchars($_SESSION['user_name']) ?>)
                    </a>
                </li>
            <?php else: ?>
                <li class="nav-item mb-2">
                    <a href="login.php" class="nav-link <?= $currentPage == 'login.php' ? 'active' : '' ?>">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="register.php" class="nav-link <?= $currentPage == 'register.php' ? 'active' : '' ?>">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>