<?php
require_once 'config/db.php';

// Redirect admin ke dashboard admin
if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'){
    header("Location: admin/dashboard.php");
    exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Buku normal (bukan flash sale)
$sqlNormal = "SELECT books.*, categories.name as category_name 
              FROM books 
              LEFT JOIN categories ON books.category_id = categories.id 
              WHERE (books.flash_sale_price IS NULL OR books.flash_sale_price = 0)";
$params = [];
if (!empty($search)) {
    $sqlNormal .= " AND (books.title LIKE ? OR books.author LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category_id > 0) {
    $sqlNormal .= " AND books.category_id = ?";
    $params[] = $category_id;
}
$sqlNormal .= " ORDER BY books.id DESC LIMIT 8";
$stmt = $pdo->prepare($sqlNormal);
$stmt->execute($params);
$normalBooks = $stmt->fetchAll();

// Buku flash sale (flash_sale_price > 0)
$flashSaleBooks = $pdo->query("SELECT * FROM books WHERE flash_sale_price IS NOT NULL AND flash_sale_price > 0 ORDER BY id DESC")->fetchAll();

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

function rupiah($angka) {
    return "Rp " . number_format($angka,0,',','.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buku Online - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Slick Carousel CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f0f2f5; font-family: 'Segoe UI', 'Poppins', sans-serif; }
        /* Sidebar */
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
            .sidebar { left: -260px; }
            .sidebar.show { left: 0; }
            .main-content { margin-left: 0; padding: 15px; }
            .menu-toggle { display: block; }
        }
        /* Search section */
        .search-section {
            background: white;
            border-radius: 24px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        /* Flash sale wrapper */
        .flash-sale-wrapper {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            border-radius: 30px;
            padding: 25px;
            margin-bottom: 40px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .flash-sale-header {
            background: rgba(0,0,0,0.1);
            border-radius: 20px;
            padding: 15px 20px;
            margin-bottom: 25px;
        }
        .flash-sale-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: white;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        .flash-sale-title i { margin-right: 10px; }
        .flash-sale-subtitle { color: #fff3e0; font-size: 0.9rem; }
        .countdown-box {
            background: rgba(0,0,0,0.3);
            display: inline-block;
            padding: 8px 15px;
            border-radius: 50px;
        }
        .countdown-label { color: white; font-weight: 500; margin-right: 10px; font-size: 0.8rem; }
        .countdown-timer {
            display: inline-block;
            font-family: monospace;
            font-size: 1.2rem;
            font-weight: bold;
            color: white;
            background: #00000066;
            padding: 4px 10px;
            border-radius: 40px;
        }
        .countdown-digit {
            background: #000000aa;
            padding: 3px 6px;
            border-radius: 8px;
            margin: 0 2px;
        }
        /* Flash sale slider */
        .flash-slider .slick-slide { padding: 0 10px; }
        .slick-prev, .slick-next {
            width: 35px;
            height: 35px;
            background: rgba(0,0,0,0.5);
            border-radius: 50%;
            z-index: 10;
        }
        .slick-prev:hover, .slick-next:hover { background: #e67e22; }
        .slick-prev:before, .slick-next:before { font-size: 20px; }
        .flash-product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            position: relative;
            margin-bottom: 10px;
        }
        .flash-product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        .flash-product-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #e74c3c;
            color: white;
            padding: 4px 10px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 0.8rem;
            z-index: 2;
        }
        .flash-product-img { height: 180px; overflow: hidden; background: #f8f9fa; }
        .flash-product-img img { width: 100%; height: 100%; object-fit: cover; display: block; transition: none; }
        .flash-product-info { padding: 12px; }
        .flash-product-title {
            font-size: 0.95rem;
            font-weight: 700;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .flash-product-author {
            font-size: 0.75rem;
            color: #7f8c8d;
            margin-bottom: 6px;
        }
        .flash-product-price .old-price {
            font-size: 0.75rem;
            text-decoration: line-through;
            color: #e74c3c;
        }
        .flash-product-price .new-price {
            font-size: 1rem;
            font-weight: bold;
            color: #e67e22;
        }
        .btn-flash-cart {
            display: block;
            text-align: center;
            background: #e67e22;
            color: white;
            border-radius: 40px;
            padding: 6px 0;
            margin-top: 10px;
            font-weight: 600;
            font-size: 0.8rem;
            transition: 0.2s;
            text-decoration: none;
        }
        .btn-flash-cart:hover { background: #d35400; color: white; }
        /* Normal product card */
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .product-card img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .product-title {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .btn-add-cart {
            background: #e67e22;
            border: none;
            border-radius: 40px;
            padding: 8px 0;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .btn-add-cart:hover { background: #d35400; }
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
            border-left: 4px solid #e67e22;
            padding-left: 15px;
        }
        @media (max-width: 576px) {
            .flash-sale-title { font-size: 1.2rem; }
            .countdown-timer { font-size: 0.9rem; }
        }
    </style>
</head>
<body>
<button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <!-- Banner promosi opsional (bisa dihapus jika tidak ingin) -->
    <img src="assets/images/banner-top.jpg" alt="Promo" class="img-fluid rounded-4 mb-4" style="max-height: 150px; width: 100%; object-fit: cover;" onerror="this.style.display='none'">

    <!-- Search & Filter -->
    <div class="search-section">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Cari judul atau penulis..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="0">Semua Kategori</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $category_id == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100" style="background:#e67e22; border:none;"><i class="fas fa-search"></i> Cari</button>
            </div>
        </form>
    </div>

    <!-- FLASH SALE SECTION (Slider) -->
    <?php if(count($flashSaleBooks) > 0): ?>
    <div class="flash-sale-wrapper">
        <div class="flash-sale-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="flash-sale-title"><i class="fas fa-bolt"></i> FLASH SALE</div>
                    <div class="flash-sale-subtitle">Diskon besar-besaran, geser untuk lihat produk</div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="countdown-box">
                        <span class="countdown-label">Berakhir dalam:</span>
                        <div class="countdown-timer">
                            <span class="countdown-digit" id="hours">00</span> :
                            <span class="countdown-digit" id="minutes">00</span> :
                            <span class="countdown-digit" id="seconds">00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flash-slider">
            <?php foreach($flashSaleBooks as $book):
                $normalPrice = $book['price'];
                $flashPrice = $book['flash_sale_price'];
                $discountPercent = round(($normalPrice - $flashPrice) / $normalPrice * 100);
            ?>
            <div>
                <div class="flash-product-card">
                    <div class="flash-product-badge">-<?= $discountPercent ?>%</div>
                    <div class="flash-product-img">
                        <img src="assets/uploads/<?= $book['image'] ?: 'no-image.jpg' ?>" alt="<?= htmlspecialchars($book['title']) ?>">
                    </div>
                    <div class="flash-product-info">
                        <div class="flash-product-title"><?= htmlspecialchars($book['title']) ?></div>
                        <div class="flash-product-author"><?= htmlspecialchars($book['author']) ?></div>
                        <div class="flash-product-price">
                            <span class="old-price"><?= rupiah($normalPrice) ?></span>
                            <span class="new-price"><?= rupiah($flashPrice) ?></span>
                        </div>
                        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'user'): ?>
                            <a href="cart.php?add=<?= $book['id'] ?>" class="btn-flash-cart"><i class="fas fa-cart-plus"></i> Beli</a>
                        <?php elseif(!isset($_SESSION['user_id'])): ?>
                            <a href="login.php" class="btn-flash-cart">Login</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- DAFTAR BUKU NORMAL -->
    <div class="section-title"><i class="fas fa-book-open"></i> Koleksi Buku</div>
    <div class="row">
        <?php if(count($normalBooks) > 0): ?>
            <?php foreach($normalBooks as $book): ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="product-card">
                    <img src="assets/uploads/<?= $book['image'] ?: 'no-image.jpg' ?>" alt="<?= htmlspecialchars($book['title']) ?>">
                    <div class="p-3">
                        <div class="product-title"><?= htmlspecialchars($book['title']) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($book['author']) ?></div>
                        <div class="mt-2 fw-bold text-success"><?= rupiah($book['price']) ?></div>
                        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'user'): ?>
                            <a href="cart.php?add=<?= $book['id'] ?>" class="btn btn-add-cart w-100 mt-3 text-white"><i class="fas fa-cart-plus"></i> Keranjang</a>
                        <?php elseif(!isset($_SESSION['user_id'])): ?>
                            <a href="login.php" class="btn btn-secondary w-100 mt-3">Login</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted py-5">Tidak ada buku ditemukan.</div>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script>
    $(document).ready(function(){
        $('.flash-slider').slick({
            infinite: true,
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: false,
            dots: true,
            arrows: true,
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 3 } },
                { breakpoint: 992, settings: { slidesToShow: 2 } },
                { breakpoint: 576, settings: { slidesToShow: 1 } }
            ]
        });
    });

    // Countdown Flash Sale (24 jam)
    function startFlashCountdown() {
        const targetTime = new Date().getTime() + (24 * 60 * 60 * 1000);
        const hoursElem = document.getElementById('hours');
        const minutesElem = document.getElementById('minutes');
        const secondsElem = document.getElementById('seconds');
        if(!hoursElem) return;
        setInterval(() => {
            const now = new Date().getTime();
            const diff = targetTime - now;
            if (diff <= 0) {
                hoursElem.innerText = '00'; minutesElem.innerText = '00'; secondsElem.innerText = '00';
                return;
            }
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            hoursElem.innerText = hours < 10 ? '0' + hours : hours;
            minutesElem.innerText = minutes < 10 ? '0' + minutes : minutes;
            secondsElem.innerText = seconds < 10 ? '0' + seconds : seconds;
        }, 1000);
    }
    startFlashCountdown();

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