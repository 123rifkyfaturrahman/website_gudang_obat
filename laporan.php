<?php
global $koneksi;
$adminRole = $_SESSION['admin']['role'] ?? $_SESSION['user']['role'];
$bulan_sekarang = date('m-Y');

// --- LOGIKA PROSES KIRIM (HANYA UNTUK PETUGAS) ---
if(isset($_POST['kirim_laporan'])) {
    $id_user = $_SESSION['admin']['id_user'] ?? $_SESSION['user']['id_user'];
    $cek = mysqli_query($koneksi, "SELECT * FROM laporan_dikirim WHERE bulan_tahun = '$bulan_sekarang'");
    
    if(mysqli_num_rows($cek) == 0) {
        mysqli_query($koneksi, "INSERT INTO laporan_dikirim (bulan_tahun, tanggal_kirim, id_user) VALUES ('$bulan_sekarang', NOW(), '$id_user')");
        echo "<script>alert('Laporan berhasil dikirim!'); window.location='index.php?page=laporan';</script>";
    }
}

// Cek Status Pengiriman
$cek_kirim = mysqli_query($koneksi, "SELECT * FROM laporan_dikirim WHERE bulan_tahun = '$bulan_sekarang'");
$sudah_dikirim = mysqli_num_rows($cek_kirim) > 0;
?>

<style>
    @media print {
        /* Sembunyikan elemen UI yang tidak perlu saat cetak */
        .sidebar, .navbar, .btn, .sticky-footer, .no-print, .alert {
            display: none !important;
        }
        #content-wrapper {
            margin: 0 !important;
            padding: 0 !important;
        }
        .container-fluid {
            padding: 0 !important;
        }
        .card {
            border: 1px solid #000 !important;
            margin-bottom: 20px !important;
        }
        .card-header {
            background-color: #f8f9fc !important;
            color: black !important;
            border-bottom: 2px solid #000 !important;
        }
        body {
            background-color: white !important;
            color: black !important;
        }
    }
</style>

<div class="row">
    <div class="col-12 d-flex justify-content-between align-items-center mb-4 no-print">
        <h1 class="h3 mb-0 text-gray-800">Laporan Bulanan: <?= date('F Y') ?></h1>
        
        <?php if($adminRole === 'pembina' && $sudah_dikirim) : ?>
            <button onclick="window.print()" class="btn btn-primary shadow-sm">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan (PDF)
            </button>
        <?php endif; ?>
    </div>

    <div class="col-12 mb-4 no-print">
        <?php if(!$sudah_dikirim) : ?>
            <div class="alert alert-warning border-left-warning">
                <strong>Perhatian!</strong> Laporan bulan ini belum dikirim oleh Petugas ke Pembina.
                <?php if($adminRole !== 'pembina') : ?>
                    <form method="POST" class="mt-2">
                        <button type="submit" name="kirim_laporan" class="btn btn-warning btn-sm">Kirim Sekarang</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php else : ?>
            <div class="alert alert-success border-left-success text-dark">
                <i class="fas fa-check-circle"></i> Laporan telah tersedia dan dapat diperiksa oleh Pembina.
            </div>
        <?php endif; ?>
    </div>

    <?php if($adminRole !== 'pembina' || ($adminRole === 'pembina' && $sudah_dikirim)) : ?>
        
        <div class="col-12 text-center d-none d-print-block">
            <h2>LAPORAN MUTASI OBAT ASRAMA</h2>
            <p>Periode: <?= date('F Y') ?></p>
            <hr>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary">
                    <h6 class="m-0 font-weight-bold text-white">Riwayat Obat Masuk (+)</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered text-dark" width="100%">
                        <thead>
                            <tr>
                                <th>Tgl</th>
                                <th>Nama Obat</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $m = mysqli_query($koneksi, "SELECT m.*, o.nama_obat FROM obat_masuk m JOIN obat o ON m.id_obat=o.id_obat WHERE DATE_FORMAT(m.tanggal_masuk, '%m-%Y') = '$bulan_sekarang'");
                            while($dm = mysqli_fetch_array($m)) {
                                echo "<tr>
                                    <td>".date('d/m', strtotime($dm['tanggal_masuk']))."</td>
                                    <td>{$dm['nama_obat']}</td>
                                    <td class='text-success'>+{$dm['jumlah_masuk']}</td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-danger">
                    <h6 class="m-0 font-weight-bold text-white">Riwayat Obat Keluar (-)</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered text-dark" width="100%">
                        <thead>
                            <tr>
                                <th>Tgl</th>
                                <th>Nama Obat</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $k = mysqli_query($koneksi, "SELECT k.*, o.nama_obat FROM obat_keluar k JOIN obat o ON k.id_obat=o.id_obat WHERE DATE_FORMAT(k.tanggal_keluar, '%m-%Y') = '$bulan_sekarang'");
                            while($dk = mysqli_fetch_array($k)) {
                                echo "<tr>
                                    <td>".date('d/m', strtotime($dk['tanggal_keluar']))."</td>
                                    <td>{$dk['nama_obat']}</td>
                                    <td class='text-danger'>-{$dk['jumlah_keluar']}</td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php else : ?>
        <div class="col-12 text-center py-5">
            <div class="card shadow p-5">
                <i class="fas fa-lock fa-4x text-gray-300 mb-3"></i>
                <h4 class="text-gray-500">Laporan belum dikirim oleh Petugas.</h4>
                <p>Silakan hubungi pengurus gudang untuk mengirimkan laporan bulan ini.</p>
            </div>
        </div>
    <?php endif; ?>
</div>