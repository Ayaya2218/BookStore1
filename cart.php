<?php
require_once 'config/db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
if($_SESSION['user_role'] == 'admin'){
    header("Location: admin/dashboard.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// Tambah ke keranjang via GET
if(isset($_GET['add'])){
    $book_id = (int)$_GET['add'];
    $check = $pdo->prepare("SELECT * FROM cart WHERE user_id=? AND book_id=?");
    $check->execute([$user_id, $book_id]);
    if($check->rowCount() > 0){
        $pdo->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id=? AND book_id=?")->execute([$user_id, $book_id]);
    } else {
        $pdo->prepare("INSERT INTO cart (user_id, book_id, quantity) VALUES (?,?,1)")->execute([$user_id, $book_id]);
    }
    header("Location: cart.php");
    exit;
}

// Hapus item via GET (fallback)
if(isset($_GET['remove'])){
    $cart_id = (int)$_GET['remove'];
    $pdo->prepare("DELETE FROM cart WHERE id=? AND user_id=?")->execute([$cart_id, $user_id]);
    header("Location: cart.php");
    exit;
}

// Ambil isi keranjang dengan harga efektif
$items = $pdo->prepare("SELECT cart.id as cart_id, books.id as book_id, books.title, books.author, books.image,
    COALESCE(books.flash_sale_price, books.price) as effective_price,
    cart.quantity 
    FROM cart JOIN books ON cart.book_id = books.id 
    WHERE cart.user_id=?");
$items->execute([$user_id]);
$cart_items = $items->fetchAll();

$total = 0;
foreach($cart_items as $item){
    $total += $item['effective_price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Toko Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #1a1a1a; font-family: 'Segoe UI', 'Poppins', sans-serif; }
        /* Sidebar */
        .sidebar { background: #2c2c2c; min-height: 100vh; width: 260px; position: fixed; top: 0; left: 0; z-index: 1000; transition: all 0.3s; box-shadow: 2px 0 15px rgba(0,0,0,0.3); }
        .sidebar .nav-link { color: #ccc; border-radius: 8px; margin: 5px 10px; transition: 0.2s; padding: 10px 15px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #e67e22; color: white; }
        .main-content { margin-left: 260px; padding: 20px 30px; transition: all 0.3s; }
        .menu-toggle { display: none; position: fixed; top: 15px; left: 15px; z-index: 1100; background: #e67e22; color: white; border: none; border-radius: 8px; padding: 8px 12px; }
        @media (max-width: 768px) { .sidebar { left: -260px; } .sidebar.show { left: 0; } .main-content { margin-left: 0; padding: 15px; } .menu-toggle { display: block; } }
        /* Cart Card */
        .cart-card { background: #2c2c2c; border-radius: 24px; padding: 25px; box-shadow: 0 15px 30px rgba(0,0,0,0.3); }
        .cart-header { border-bottom: 2px solid #e67e22; padding-bottom: 12px; margin-bottom: 25px; }
        .cart-header h2 { color: #e67e22; font-weight: 600; display: inline-block; background: #1a1a1a; padding: 6px 20px; border-radius: 40px; font-size: 1.5rem; }
        /* Item cart grid */
        .cart-item { background: #1a1a1a; border-radius: 20px; margin-bottom: 16px; padding: 16px; transition: 0.2s; }
        .cart-item:hover { background: #252525; transform: translateY(-2px); }
        .cart-item-grid { display: grid; grid-template-columns: 100px 1fr auto auto auto; gap: 15px; align-items: center; }
        @media (max-width: 768px) { .cart-item-grid { grid-template-columns: 80px 1fr; gap: 10px; } .cart-item-grid .qty-wrapper { grid-column: span 2; display: flex; justify-content: space-between; } }
        .book-img { width: 80px; height: 100px; object-fit: cover; border-radius: 12px; background: #2c2c2c; }
        .book-info h5 { color: white; font-weight: 600; margin-bottom: 4px; }
        .book-info p { color: #aaa; font-size: 0.8rem; margin: 0; }
        .price { color: #e67e22; font-weight: bold; white-space: nowrap; }
        .qty-wrapper { display: flex; align-items: center; gap: 8px; background: #2c2c2c; border-radius: 40px; padding: 4px 12px; width: fit-content; }
        .qty-input { width: 45px; text-align: center; background: transparent; border: none; color: white; font-weight: bold; }
        .qty-input:focus { outline: none; }
        .qty-btn { background: #e67e22; border: none; width: 28px; height: 28px; border-radius: 50%; color: white; font-weight: bold; transition: 0.2s; }
        .qty-btn:hover { background: #d35400; transform: scale(1.05); }
        .subtotal { font-weight: bold; color: #e67e22; font-size: 1.1rem; white-space: nowrap; }
        .remove-btn { background: #3a1a1a; border: none; color: #e67e22; border-radius: 30px; padding: 6px 12px; transition: 0.2s; font-size: 0.8rem; }
        .remove-btn:hover { background: #e67e22; color: white; }
        .total-section { background: #1a1a1a; border-radius: 20px; padding: 20px; margin-top: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .total-text { font-size: 1.2rem; font-weight: 600; color: white; }
        .total-amount { font-size: 1.8rem; font-weight: 800; color: #e67e22; }
        .btn-checkout { background: #e67e22; border: none; border-radius: 40px; padding: 12px 30px; font-weight: bold; transition: 0.3s; }
        .btn-checkout:hover { background: #d35400; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(230,126,34,0.4); }
        /* Empty cart styles - improved */
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            color: #aaa;
        }
        .empty-cart i {
            font-size: 4rem;
            color: #e67e22;
            margin-bottom: 20px;
        }
        .empty-cart p {
            font-size: 1.2rem;
            margin-bottom: 25px;
        }
        .btn-shop {
            background: #d96500ed;
            border: none;
            border-radius: 40px;
            padding: 10px 30px;
            color: white;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-shop:hover {
            background: #d47230;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230,126,34,0.4);
            color: white;
        }
        .toast-message { position: fixed; bottom: 30px; right: 30px; background: #2ecc71; color: white; padding: 12px 24px; border-radius: 40px; display: none; z-index: 2000; }
        @media (max-width: 768px) { .cart-card { padding: 15px; } .total-section { flex-direction: column; text-align: center; } .price, .subtotal { font-size: 1rem; } }
    </style>
</head>
<body>
<button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="cart-card">
        <div class="cart-header">
            <h2><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h2>
        </div>
        <?php if(empty($cart_items)): ?>
            <div class="empty-cart">
                <i class="fas fa-box-open"></i>
                <p>Keranjang belanjamu masih kosong</p>
                <a href="index.php" class="btn-shop">
                    <i class="fas fa-store me-2"></i> Belanja Sekarang
                </a>
            </div>
        <?php else: ?>
            <div id="cart-items-list">
                <?php foreach($cart_items as $item): ?>
                <div class="cart-item" data-cart-id="<?= $item['cart_id'] ?>" data-price="<?= $item['effective_price'] ?>">
                    <div class="cart-item-grid">
                        <div><img src="assets/uploads/<?= $item['image'] ?: 'no-image.jpg' ?>" class="book-img" alt="<?= htmlspecialchars($item['title']) ?>"></div>
                        <div class="book-info"><h5><?= htmlspecialchars($item['title']) ?></h5><p><?= htmlspecialchars($item['author']) ?></p></div>
                        <div class="price">Rp <?= number_format($item['effective_price'],0,',','.') ?></div>
                        <div class="qty-wrapper">
                            <button class="qty-btn dec-qty">-</button>
                            <input type="number" class="qty-input" value="<?= $item['quantity'] ?>" min="0" step="1">
                            <button class="qty-btn inc-qty">+</button>
                        </div>
                        <div class="subtotal" id="subtotal-<?= $item['cart_id'] ?>">Rp <?= number_format($item['effective_price'] * $item['quantity'],0,',','.') ?></div>
                        <div><button class="remove-btn" data-id="<?= $item['cart_id'] ?>"><i class="fas fa-trash-alt"></i> Hapus</button></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="total-section">
                <span class="total-text"><i class="fas fa-receipt"></i> Total Belanja</span>
                <span class="total-amount" id="total-amount">Rp <?= number_format($total,0,',','.') ?></span>
                <a href="checkout.php" class="btn btn-checkout"><i class="fas fa-credit-card"></i> Checkout</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<div id="toast" class="toast-message"><i class="fas fa-check-circle"></i> <span id="toast-text"></span></div>
<script>
function showMessage(msg, isError = false) {
    const toast = document.getElementById('toast');
    const toastText = document.getElementById('toast-text');
    toastText.innerText = msg;
    toast.style.backgroundColor = isError ? '#e74c3c' : '#2ecc71';
    toast.style.display = 'block';
    setTimeout(() => { toast.style.display = 'none'; }, 3000);
}
async function updateCart(cartId, quantity, rowElement) {
    try {
        const formData = new FormData();
        formData.append('cart_id', cartId);
        formData.append('quantity', quantity);
        const response = await fetch('update_cart_ajax.php', { method: 'POST', body: formData });
        const data = await response.json();
        if (data.success) {
            document.getElementById('total-amount').innerText = 'Rp ' + data.total;
            if (quantity === 0) {
                rowElement.remove();
                showMessage('Item dihapus dari keranjang');
                if (document.querySelectorAll('.cart-item').length === 0) location.reload();
            } else {
                if (data.subtotal) document.getElementById('subtotal-' + cartId).innerText = 'Rp ' + data.subtotal;
                showMessage('Jumlah diperbarui');
            }
        } else { showMessage('Error: ' + data.error, true); }
    } catch (error) { showMessage('Gagal koneksi ke server', true); }
}
document.querySelectorAll('.cart-item').forEach(row => {
    const cartId = row.dataset.cartId;
    const qtyInput = row.querySelector('.qty-input');
    const incBtn = row.querySelector('.inc-qty');
    const decBtn = row.querySelector('.dec-qty');
    const removeBtn = row.querySelector('.remove-btn');
    const update = () => {
        let newQty = parseInt(qtyInput.value);
        if (isNaN(newQty)) newQty = 0;
        if (newQty < 0) newQty = 0;
        updateCart(cartId, newQty, row);
    };
    qtyInput.addEventListener('change', update);
    incBtn.addEventListener('click', () => { qtyInput.value = parseInt(qtyInput.value) + 1; update(); });
    decBtn.addEventListener('click', () => { let v = parseInt(qtyInput.value); if(v > 0) qtyInput.value = v - 1; update(); });
    removeBtn.addEventListener('click', () => updateCart(cartId, 0, row));
});
const menuToggle = document.getElementById('menuToggle'), sidebar = document.getElementById('sidebar');
if(menuToggle) menuToggle.addEventListener('click', () => sidebar.classList.toggle('show'));
</script>
<?php include 'footer.php'; ?>
</body>
</html>