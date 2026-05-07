<?php 
include 'koneksi.php'; 

// 1. Cek Session agar tidak error
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Perbaikan pemanggilan session (menggunakan null coalescing ?? agar aman)
$nama_user  = $_SESSION['user']['nama'] ?? $_SESSION['nama'] ?? 'Admin';
$level_user = $_SESSION['user']['level'] ?? $_SESSION['level'] ?? 'User';

// 2. Query Data (Pastikan variabel $koneksi sesuai dengan isi koneksi.php kamu)
// Jika di koneksi.php menggunakan $conn, ganti semua $koneksi di bawah jadi $conn
$total_obat       = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM obat"));
$total_masuk      = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM obat_masuk"));
$total_keluar     = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM obat_keluar"));
$total_permintaan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM permintaan_obat"));
$total_user       = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM user"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard - Gudang Obat</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    
    <style>
        /* Penyesuaian agar mirip persis dengan gambar yang kamu mau */
        .card {
            border: none;
            border-radius: 5px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }
        .user-info-section {
            background-color: #fff;
            padding: 20px;
            border-top: 1px solid #e3e6f0;
        }
        .user-info-section table td {
            padding: 5px 0;
            color: #858796;
        }
        .user-info-section table td:first-child {
            width: 150px;
            font-weight: bold;
        }
    </style>
</head>

<body id="page-top">

    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <a href="#" onclick="window.print()" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
            </a>
        </div>

        <div class="row">

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Obat</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_obat; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-list fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Obat Masuk</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_masuk; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-book fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Obat Keluar</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_keluar; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-comments fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Permintaan</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_permintaan; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total User</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_user; ?></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="user-info-section">
                    <table>
                        <tr>
                            <td>Nama</td>
                            <td>: <?= htmlspecialchars($nama_user); ?></td>
                        </tr>
                        <tr>
                            <td>Level User</td>
                            <td>: <?= htmlspecialchars($level_user); ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Login</td>
                            <td>: <?= date('d-m-Y'); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

    </div>

</body>
</html>