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

// Hitung ulang total dengan harga efektif (flash sale jika ada)
$stmt = $pdo->prepare("SELECT SUM(COALESCE(books.flash_sale_price, books.price) * cart.quantity) as total 
                       FROM cart JOIN books ON cart.book_id = books.id WHERE cart.user_id = ?");
$stmt->execute([$user_id]);
$total = $stmt->fetchColumn();
if(!$total || $total <= 0){
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f0f2f5; overflow-x: hidden; }
        .sidebar { background: linear-gradient(180deg, #1e2a3a, #0f1724); min-height: 100vh; width: 260px; position: fixed; top: 0; left: 0; z-index: 1000; transition: all 0.3s; }
        .sidebar .nav-link { color: #e2e8f0; border-radius: 8px; margin: 5px 10px; padding: 10px 15px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #e67e22; color: white; }
        .main-content { margin-left: 260px; padding: 20px 30px; transition: all 0.3s; }
        .menu-toggle { display: none; position: fixed; top: 15px; left: 15px; z-index: 1100; background: #e67e22; color: white; border: none; border-radius: 8px; padding: 8px 12px; }
        @media (max-width: 768px) { .sidebar { left: -260px; } .sidebar.show { left: 0; } .main-content { margin-left: 0; padding: 15px; } .menu-toggle { display: block; } }
        .checkout-card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); max-width: 700px; margin: 0 auto; }
        .payment-method-card { border: 2px solid #dee2e6; border-radius: 12px; padding: 15px; margin-bottom: 15px; cursor: pointer; transition: 0.2s; }
        .payment-method-card:hover, .payment-method-card.active { border-color: #e67e22; background: #fff3e0; }
        .qris-info { background: #f8f9fa; border-radius: 12px; padding: 20px; margin-top: 15px; }
    </style>
</head>
<body>
<button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="checkout-card">
        <h2><i class="fas fa-credit-card"></i> Checkout</h2>
        <p>Total yang harus dibayar: <strong class="text-success fs-4">Rp <?= number_format($total,0,',','.') ?></strong></p>
        <form method="POST" action="checkout_process.php" enctype="multipart/form-data" id="checkoutForm">
            <div class="mb-3">
                <label>Alamat Pengiriman</label>
                <textarea name="address" class="form-control" rows="3" required placeholder="Masukkan alamat lengkap"></textarea>
            </div>
            <label>Metode Pembayaran</label>
            <div id="paymentMethodWrapper">
                <div class="payment-method-card" data-method="COD">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="COD" required>
                        <label class="form-check-label fw-bold" for="cod"><i class="fas fa-truck"></i> Cash on Delivery (COD)</label>
                        <p class="text-muted small mt-1">Bayar saat barang tiba. Pesanan perlu disetujui admin terlebih dahulu.</p>
                    </div>
                </div>
                <div class="payment-method-card" data-method="QRIS">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="qris" value="QRIS">
                        <label class="form-check-label fw-bold" for="qris"><i class="fas fa-qrcode"></i> QRIS (Scan & Bayar)</label>
                        <p class="text-muted small mt-1">Transfer via QRIS, upload bukti pembayaran untuk verifikasi admin.</p>
                    </div>
                </div>
            </div>
            <div id="qrisSection" style="display: none;">
                <div class="qris-info">
                    <h6><i class="fas fa-qrcode"></i> Petunjuk Pembayaran QRIS</h6>
                    <p>Scan QR Code berikut menggunakan aplikasi mobile banking atau e-wallet:</p>
                    <div class="text-center mb-3">
                        <img src="assets/images/qris.jpeg" alt="QRIS Code" style="width: 180px; border: 1px solid #ddd; border-radius: 12px;">
                    </div>
                    <div class="mb-3">
                        <label>Upload Bukti Pembayaran (JPG/PNG)</label>
                        <input type="file" name="payment_proof" class="form-control" accept="image/*">
                        <small class="text-muted">Upload screenshot atau foto bukti transfer</small>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-3" style="background: #e67e22; border: none; padding: 12px; border-radius: 40px; font-weight: bold;">Konfirmasi Pesanan</button>
            <a href="cart.php" class="btn btn-secondary w-100 mt-2">Kembali ke Keranjang</a>
        </form>
    </div>
</div>
<script>
    const paymentCards = document.querySelectorAll('.payment-method-card');
    const qrisSection = document.getElementById('qrisSection');
    const codRadio = document.getElementById('cod');
    const qrisRadio = document.getElementById('qris');
    paymentCards.forEach(card => {
        card.addEventListener('click', function() {
            const method = this.dataset.method;
            if(method === 'COD') { codRadio.checked = true; qrisSection.style.display = 'none'; }
            else { qrisRadio.checked = true; qrisSection.style.display = 'block'; }
            paymentCards.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
        });
    });
    codRadio.addEventListener('change', function() { if(this.checked) { qrisSection.style.display = 'none'; document.querySelector('.payment-method-card[data-method="COD"]').classList.add('active'); document.querySelector('.payment-method-card[data-method="QRIS"]').classList.remove('active'); } });
    qrisRadio.addEventListener('change', function() { if(this.checked) { qrisSection.style.display = 'block'; document.querySelector('.payment-method-card[data-method="QRIS"]').classList.add('active'); document.querySelector('.payment-method-card[data-method="COD"]').classList.remove('active'); } });
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    menuToggle.addEventListener('click', () => sidebar.classList.toggle('show'));
</script>
<?php include 'footer.php'; ?>
</body>
</html>