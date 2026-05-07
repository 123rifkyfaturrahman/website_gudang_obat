<?php
session_start();
include "koneksi.php";

// Cek apakah user login
if (!isset($_SESSION['user'])) {
    header('location:login.php');
    exit;
}

// Ambil data admin/user dari session
$admin = $_SESSION['admin'] ?? $_SESSION['user']; 
$adminRole = $admin['role'] ?? null;
$adminUsername = $admin['username'] ?? 'Guest';

// --- SISTEM ROUTING & PROTEKSI ROLE ---
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Halaman yang HANYA boleh diakses Pengurus (Pembina dilarang masuk)
$halaman_khusus_pengurus = [
    'tambah_obat', 
    'edit_obat', 
    'hapus_obat', 
    'obat_masuk', 
    'tambah_obat_masuk', 
    'hapus_obat_masuk',
    'obat_keluar',
    'tambah_obat_keluar',
    'user'
];

$akses_ditolak = false;
if ($adminRole === 'pembina' && in_array($page, $halaman_khusus_pengurus)) {
    $akses_ditolak = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Gudang Obat Asrama - Dashboard</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        .bg-gradient-success {
            background: #269b9b !important;
            background-image: linear-gradient(180deg, #2bc0bb 10%, #22b4be 100%) !important;
        }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-medkit"></i></div>
                <div class="sidebar-brand-text mx-3">Gudang Obat <sup>Asrama</sup></div>
            </a>

            <hr class="sidebar-divider my-0">
            <li class="nav-item active">
                <a class="nav-link" href="index.php"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Menu Pantauan</div>

            <li class="nav-item">
                <a class="nav-link" href="index.php?page=obat"><i class="fas fa-fw fa-pills"></i><span>Data Obat</span></a>
            </li>

            <?php if($adminRole !== 'pembina') : ?>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=obat_masuk"><i class="fas fa-fw fa-arrow-circle-down"></i><span>Obat Masuk</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=permintaan_obat"><i class="fas fa-fw fa-hand-holding-medical"></i><span>Permintaan Obat</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=obat_keluar"><i class="fas fa-fw fa-arrow-circle-up"></i><span>Obat Keluar</span></a>
                </li>
            <?php endif; ?>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Laporan</div>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=laporan"><i class="fas fa-fw fa-file-invoice"></i><span>Laporan Stok</span></a>
            </li>

            <?php if($adminRole == 'pembina') : ?>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=pembina_persetujuan"><i class="fas fa-fw fa-check-square"></i><span>Konfirmasi Permintaan</span></a>
                </li>
            <?php endif; ?>

            <hr class="sidebar-divider">
            <?php if($adminRole !== 'pembina') : ?>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=user"><i class="fas fa-fw fa-users"></i><span>Manajemen User</span></a>
            </li>
            <?php endif; ?>

            <li class="nav-item">
                <a class="nav-link" href="logout.php"><i class="fas fa-fw fa-sign-out-alt"></i><span>Logout</span></a>
            </li>
            <hr class="sidebar-divider d-none d-md-block">
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"><i class="fa fa-bars"></i></button>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= htmlspecialchars($adminUsername) ?> (<?= ucfirst($adminRole) ?>)</span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="container-fluid">
                    <?php
                    if ($akses_ditolak) {
                        echo "<div class='alert alert-danger shadow font-weight-bold'><i class='fas fa-exclamation-triangle'></i> Akses Ditolak! Anda (Pembina) hanya diperbolehkan melihat data (Read-Only).</div>";
                    } else {
                        if (file_exists($page . '.php')) {
                            include $page . '.php';
                        } else {
                            echo "<div class='alert alert-warning text-center shadow'><h4>404</h4>Halaman <b>$page</b> tidak ditemukan.</div>";
                        }
                    }
                    ?>
                </div>
            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto"><span>Copyright &copy; Gudang Obat Asrama 2026</span></div>
                </div>
            </footer>
        </div>
    </div>

    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>
</html>