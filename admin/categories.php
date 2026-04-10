<?php
require_once '../config/db.php';
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

if(isset($_POST['add'])){
    $name = trim($_POST['name']);
    if(!empty($name)){
        $pdo->prepare("INSERT INTO categories (name) VALUES (?)")->execute([$name]);
        $_SESSION['success'] = "Kategori berhasil ditambahkan.";
    }
    header("Location: categories.php");
    exit;
}
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    if(!empty($name)){
        $pdo->prepare("UPDATE categories SET name=? WHERE id=?")->execute([$name, $id]);
        $_SESSION['success'] = "Kategori berhasil diperbarui.";
    }
    header("Location: categories.php");
    exit;
}
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $check = $pdo->prepare("SELECT COUNT(*) FROM books WHERE category_id = ? AND stock > 0");
    $check->execute([$id]);
    if($check->fetchColumn() > 0){
        $_SESSION['error'] = "Kategori tidak bisa dihapus karena masih ada buku dengan stok > 0.";
    } else {
        $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([$id]);
        $_SESSION['success'] = "Kategori berhasil dihapus.";
    }
    header("Location: categories.php");
    exit;
}

// Ambil kategori beserta total stok (SUM stock) dan flag apakah ada stok > 0
$categories = $pdo->query("SELECT c.*, 
    COALESCE(SUM(b.stock), 0) as total_stok,
    (SELECT COUNT(*) FROM books WHERE category_id = c.id AND stock > 0) as ada_stok_positif
    FROM categories c 
    LEFT JOIN books b ON c.id = b.category_id 
    GROUP BY c.id 
    ORDER BY c.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Kategori</title>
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
            <h3><i class="fas fa-tags"></i> Kategori Buku</h3>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <form method="POST" class="row g-3 mb-4">
                <div class="col-auto"><input type="text" name="name" class="form-control" placeholder="Nama kategori baru" required></div>
                <div class="col-auto"><button type="submit" name="add" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Total Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($categories as $cat): ?>
                        <tr>
                            <td><?= $cat['id'] ?></td>
                            <td><?= htmlspecialchars($cat['name']) ?></td>
                            <td><?= number_format($cat['total_stok']) ?> unit</td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $cat['id'] ?>"><i class="fas fa-edit"></i> Edit</button>
                                <?php if($cat['ada_stok_positif'] == 0): ?>
                                    <a href="?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus kategori ini?')"><i class="fas fa-trash"></i> Hapus</a>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-secondary" disabled title="Masih ada buku dengan stok > 0"><i class="fas fa-ban"></i> Terkunci</button>
                                <?php endif; ?>
                             </td>
                        </tr>
                        <!-- Modal Edit -->
                        <div class="modal fade" id="editModal<?= $cat['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Kategori</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                                            <div class="mb-3">
                                                <label>Nama Kategori</label>
                                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($cat['name']) ?>" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" name="edit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
</body>
</html> 