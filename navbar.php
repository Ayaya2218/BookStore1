<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">📚 TokoBuku</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['user_role'] == 'user'): ?>
                        <li class="nav-item"><a class="nav-link" href="contact.php">Masukan</a></li>  <!-- Ganti dari Kontak -->
                        <li class="nav-item"><a class="nav-link" href="cart.php">🛒 Keranjang</a></li>
                        <li class="nav-item"><a class="nav-link" href="chat.php"><i class="fas fa-comment-dots"></i> Chat Admin</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout (<?= $_SESSION['user_name'] ?>)</a></li>
                    <?php elseif($_SESSION['user_role'] == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">⚙️ Admin Panel</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin/chat.php"><i class="fas fa-comments"></i> Chat Customer</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout (<?= $_SESSION['user_name'] ?>)</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Masukan</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>