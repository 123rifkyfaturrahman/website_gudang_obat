<?php
session_start();
if (isset($_SESSION['user'])) {
    header('location:index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Manajemen Obat Asrama</title>
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #198754 0%, #0d4a2e 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            padding: 40px;
        }
        .form-control-user {
            border-radius: 12px !important;
            padding: 1.5rem 1rem !important;
            border: 1px solid #e3e6f0;
        }
        .btn-login {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            color: white;
            transition: 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(25, 135, 84, 0.3);
            color: white;
        }
        .brand-logo {
            font-size: 3rem;
            color: #198754;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="login-card text-center">
    <div class="brand-logo">
        <i class="fas fa-prescription-bottle-medical"></i>
    </div>
    <h4 class="text-gray-900 fw-bold mb-2">Selamat Datang</h4>
    <p class="text-muted small mb-4">Silakan login untuk mengelola stok obat</p>

    <form action="proses_login.php" method="POST">
        <div class="form-group mb-3 text-left">
            <label class="small fw-bold ms-1">Username</label>
            <input type="text" name="username" class="form-control form-control-user" placeholder="Masukkan username..." required autofocus>
        </div>
        <div class="form-group mb-4 text-left">
            <label class="small fw-bold ms-1">Password</label>
            <input type="password" name="password" class="form-control form-control-user" placeholder="Masukkan password..." required>
        </div>
        <button type="submit" class="btn btn-login w-100 mb-3">
            Masuk ke Sistem <i class="fas fa-sign-in-alt ms-2"></i>
        </button>
    </form>
    
    <hr>
    <div class="text-center">
        <small class="text-muted">&copy; 2026 Gudang Obat Asrama</small>
    </div>
</div>

</body>
</html>