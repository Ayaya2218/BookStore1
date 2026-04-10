<?php
require_once '../config/db.php';
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

function uploadImage($file){
    $target_dir = "../assets/uploads/";
    if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $fileName = time() . '_' . basename($file["name"]);
    $target_file = $target_dir . $fileName;
    if(move_uploaded_file($file["tmp_name"], $target_file)){
        return $fileName;
    }
    return null;
}

// Tambah buku
if(isset($_POST['add'])){
    $cat_id = $_POST['category_id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $stock = $_POST['stock'];
    $image = uploadImage($_FILES['image']) ?? '';
    $flash_sale_price = (isset($_POST['is_flash_sale']) && $_POST['is_flash_sale'] == 1 && !empty($_POST['flash_sale_price'])) ? $_POST['flash_sale_price'] : NULL;
    $stmt = $pdo->prepare("INSERT INTO books (category_id, title, author, price, description, stock, image, flash_sale_price) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->execute([$cat_id, $title, $author, $price, $desc, $stock, $image, $flash_sale_price]);
    $_SESSION['success'] = "Buku berhasil ditambahkan.";
    header("Location: books.php");
    exit;
}

// Edit buku
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $cat_id = $_POST['category_id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $stock = $_POST['stock'];
    $imageOld = $_POST['old_image'];
    if($_FILES['image']['error'] == 0){
        $image = uploadImage($_FILES['image']);
        if($image) $imageOld = $image;
    }
    $flash_sale_price = (isset($_POST['is_flash_sale']) && $_POST['is_flash_sale'] == 1 && !empty($_POST['flash_sale_price'])) ? $_POST['flash_sale_price'] : NULL;
    $stmt = $pdo->prepare("UPDATE books SET category_id=?, title=?, author=?, price=?, description=?, stock=?, image=?, flash_sale_price=? WHERE id=?");
    $stmt->execute([$cat_id, $title, $author, $price, $desc, $stock, $imageOld, $flash_sale_price, $id]);
    $_SESSION['success'] = "Buku berhasil diperbarui.";
    header("Location: books.php");
    exit;
}

// Hapus buku
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM books WHERE id=?")->execute([$id]);
    $_SESSION['success'] = "Buku berhasil dihapus.";
    header("Location: books.php");
    exit;
}

$books = $pdo->query("SELECT books.*, categories.name as cat_name FROM books LEFT JOIN categories ON books.category_id = categories.id ORDER BY id DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Buku</title>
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
            <h3><i class="fas fa-book"></i> Manajemen Buku</h3>
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus"></i> Tambah Buku</button>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Harga Normal</th><th>Flash Sale</th><th>Stok</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($books as $b): ?>
                        <tr>
                            <td><?= $b['id'] ?></td>
                            <td><img src="../assets/uploads/<?= $b['image'] ?: 'no-image.jpg' ?>" width="50" height="50" style="object-fit: cover;"></td>
                            <td><?= htmlspecialchars($b['title']) ?></td>
                            <td><?= htmlspecialchars($b['cat_name']) ?></td>
                            <td>Rp <?= number_format($b['price'],0,',','.') ?></td>
                            <td><?= $b['flash_sale_price'] ? 'Rp '.number_format($b['flash_sale_price'],0,',','.').' <span class="badge bg-danger">Flash</span>' : '-' ?></td>
                            <td><?= $b['stock'] ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $b['id'] ?>"><i class="fas fa-edit"></i> Edit</button>
                                <a href="?delete=<?= $b['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus buku ini?')"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <!-- Modal Edit -->
                        <div class="modal fade" id="editModal<?= $b['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Buku</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                            <input type="hidden" name="old_image" value="<?= $b['image'] ?>">
                                            <div class="mb-2"><label>Kategori</label><select name="category_id" class="form-select"><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $c['id']==$b['category_id']?'selected':'' ?>><?= $c['name'] ?></option><?php endforeach; ?></select></div>
                                            <div class="mb-2"><label>Judul</label><input type="text" name="title" class="form-control" value="<?= htmlspecialchars($b['title']) ?>" required></div>
                                            <div class="mb-2"><label>Penulis</label><input type="text" name="author" class="form-control" value="<?= htmlspecialchars($b['author']) ?>"></div>
                                            <div class="mb-2"><label>Harga Normal (Rp)</label><input type="number" name="price" class="form-control" value="<?= $b['price'] ?>" required></div>
                                            <div class="mb-2"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_flash_sale" id="edit_flash_<?= $b['id'] ?>" value="1" <?= $b['flash_sale_price'] ? 'checked' : '' ?>><label class="form-check-label">Aktifkan Flash Sale (harga khusus)</label></div></div>
                                            <div class="mb-2" id="edit_flash_div_<?= $b['id'] ?>" style="display: <?= $b['flash_sale_price'] ? 'block' : 'none' ?>;"><label>Harga Flash Sale (Rp)</label><input type="number" name="flash_sale_price" class="form-control" value="<?= $b['flash_sale_price'] ?>"></div>
                                            <div class="mb-2"><label>Stok</label><input type="number" name="stock" class="form-control" value="<?= $b['stock'] ?>"></div>
                                            <div class="mb-2"><label>Deskripsi</label><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($b['description']) ?></textarea></div>
                                            <div class="mb-2"><label>Gambar Baru (kosongkan jika tidak diubah)</label><input type="file" name="image" class="form-control"></div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" name="edit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <script>
                            (function() {
                                let chk = document.getElementById('edit_flash_<?= $b['id'] ?>');
                                let div = document.getElementById('edit_flash_div_<?= $b['id'] ?>');
                                if(chk) chk.addEventListener('change', function() { div.style.display = this.checked ? 'block' : 'none'; });
                            })();
                        </script>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Buku -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Buku Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label>Kategori</label><select name="category_id" class="form-select" required><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>"><?= $c['name'] ?></option><?php endforeach; ?></select></div>
                    <div class="mb-2"><label>Judul</label><input type="text" name="title" class="form-control" required></div>
                    <div class="mb-2"><label>Penulis</label><input type="text" name="author" class="form-control"></div>
                    <div class="mb-2"><label>Harga Normal (Rp)</label><input type="number" name="price" class="form-control" required></div>
                    <div class="mb-2"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_flash_sale" id="addFlashCheck" value="1"><label class="form-check-label">Aktifkan Flash Sale (harga khusus)</label></div></div>
                    <div class="mb-2" id="addFlashDiv" style="display:none;"><label>Harga Flash Sale (Rp)</label><input type="number" name="flash_sale_price" class="form-control" placeholder="Masukkan harga diskon"></div>
                    <div class="mb-2"><label>Stok</label><input type="number" name="stock" class="form-control"></div>
                    <div class="mb-2"><label>Deskripsi</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                    <div class="mb-2"><label>Gambar</label><input type="file" name="image" class="form-control"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const addChk = document.getElementById('addFlashCheck');
    const addDiv = document.getElementById('addFlashDiv');
    if(addChk) addChk.addEventListener('change', function() { addDiv.style.display = this.checked ? 'block' : 'none'; });
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    menuToggle.addEventListener('click', () => sidebar.classList.toggle('show'));
    document.addEventListener('click', (e) => { if(window.innerWidth <= 768 && sidebar.classList.contains('show') && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) sidebar.classList.remove('show'); });
</script>
</body>
</html>