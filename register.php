<?php
require_once 'config/db.php';
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_role'] == 'admin') header("Location: admin/dashboard.php");
    else header("Location: index.php");
    exit;
}

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = md5($_POST['password']);
    $confirm = md5($_POST['confirm_password']);
    
    if($pass !== $confirm){
        $error = "Password tidak cocok!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?,?,?)");
            $stmt->execute([$name, $email, $pass]);
            header("Location: login.php?msg=register_success");
            exit;
        } catch(PDOException $e){
            $error = "Email sudah terdaftar!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Toko Buku</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-card {
            background: #2c2c2c;
            border-radius: 24px;
            padding: 40px 35px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
            transition: 0.3s;
        }
        .register-card:hover {
            transform: translateY(-5px);
        }
        .brand {
            text-align: center;
            margin-bottom: 30px;
        }
        .brand i {
            font-size: 3rem;
            color: #e67e22;
        }
        .brand h2 {
            color: #e67e22;
            font-weight: 600;
            margin-top: 10px;
            letter-spacing: 1px;
        }
        .brand p {
            color: #aaa;
            font-size: 0.85rem;
        }
        .form-control {
            background: #1a1a1a;
            border: 1px solid #3a3a3a;
            border-radius: 12px;
            padding: 12px 15px;
            color: #fff;
            transition: 0.2s;
        }
        .form-control:focus {
            background: #1a1a1a;
            border-color: #e67e22;
            box-shadow: 0 0 0 3px rgba(230,126,34,0.2);
            color: #fff;
        }
        .form-control::placeholder {
            color: #6c6c6c;
        }
        .btn-register {
            background: #e67e22;
            border: none;
            border-radius: 40px;
            padding: 12px;
            font-weight: bold;
            font-size: 1rem;
            width: 100%;
            color: white;
            transition: 0.3s;
        }
        .btn-register:hover {
            background: #d35400;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230,126,34,0.4);
        }
        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #aaa;
        }
        .login-link a {
            color: #e67e22;
            text-decoration: none;
            font-weight: 500;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .alert {
            border-radius: 12px;
            background: #3a1a1a;
            border: none;
            color: #e67e22;
        }
        hr {
            border-color: #3a3a3a;
            margin: 20px 0;
        }
    </style>
</head>
<body>
<div class="register-card">
    <div class="brand">
        <i class="fas fa-user-plus"></i>
        <h2>DAFTAR AKUN</h2>
        <p>Isi data berikut untuk bergabung</p>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label text-light">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" placeholder="Nama Anda" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label text-light">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-light">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-light">Konfirmasi Password</label>
            <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
        </div>
        <button type="submit" class="btn-register"><i class="fas fa-check-circle me-2"></i> Daftar</button>
    </form>

    <hr>
    <div class="login-link">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
</div>
</body>
</html>