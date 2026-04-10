<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar" id="sidebar">
    <div class="p-3">
        <h4 class="text-center mb-4" style="color: #e67e22;">Admin Panel</h4>
        <hr>
        <ul class="nav nav-pills flex-column">
            <li class="nav-item mb-2">
                <a href="dashboard.php" class="nav-link <?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="categories.php" class="nav-link <?= $currentPage == 'categories.php' ? 'active' : '' ?>">
                    <i class="fas fa-tags"></i> Kategori
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="books.php" class="nav-link <?= $currentPage == 'books.php' ? 'active' : '' ?>">
                    <i class="fas fa-book"></i> Buku
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="users.php" class="nav-link <?= $currentPage == 'users.php' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> User
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="orders.php" class="nav-link <?= $currentPage == 'orders.php' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i> Pesanan
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="messages.php" class="nav-link <?= $currentPage == 'messages.php' ? 'active' : '' ?>">
                    <i class="fas fa-envelope"></i> Pesan Masuk
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="chat.php" class="nav-link <?= $currentPage == 'chat.php' ? 'active' : '' ?>">
                    <i class="fas fa-comments"></i> Chat Customer
                </a>
            </li>
            <li class="nav-item">
                <a href="../logout.php" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</div>
<style>
    .sidebar {
        background: #1a1a1a;
        min-height: 100vh;
        width: 260px;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        transition: all 0.3s;
        box-shadow: 2px 0 10px rgba(0,0,0,0.3);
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
    @media (max-width: 768px) {
        .sidebar { left: -260px; }
        .sidebar.show { left: 0; }
    }
</style>