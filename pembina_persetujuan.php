<?php
// Cek jika yang login bukan pembina
if ($_SESSION['role'] !== 'pembina') {
    echo "<script>alert('Akses Ditolak!'); window.location.href='index.php';</script>";
    exit;
}
?>

<div class="container-fluid py-4">
    <div class="card glass-card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold text-dark m-0">Persetujuan Permintaan Obat</h5>
            <p class="text-muted small m-0">Daftar permintaan yang memerlukan konfirmasi Anda.</p>
        </div>
        <div class="table-responsive">
            <table class="table align-middle m-0">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="ps-4">TANGGAL</th>
                        <th>NAMA OBAT</th>
                        <th>JUMLAH</th>
                        <th>STATUS</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Ambil data yang statusnya 'pending'
                    $query = mysqli_query($koneksi, "SELECT p.*, o.nama_obat FROM permintaan_obat p 
                                                     JOIN obat o ON p.id_obat = o.id_obat 
                                                     WHERE p.status = 'pending' 
                                                     ORDER BY p.id_permintaan DESC");
                    
                    if(mysqli_num_rows($query) > 0) {
                        while($p = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td class="ps-4"><?= date('d M Y', strtotime($p['tanggal_permintaan'])); ?></td>
                        <td class="fw-bold"><?= $p['nama_obat']; ?></td>
                        <td><?= $p['jumlah_permintaan']; ?></td>
                        <td><span class="badge bg-warning-subtle text-warning text-uppercase">Pending</span></td>
                        <td class="text-center">
                            <a href="proses_konfirmasi.php?id=<?= $p['id_permintaan']; ?>&aksi=setuju" 
                               class="btn btn-success btn-sm px-3" onclick="return confirm('Setujui permintaan ini?')">
                                <i class="fas fa-check me-1"></i> Setuju
                            </a>
                            <a href="proses_konfirmasi.php?id=<?= $p['id_permintaan']; ?>&aksi=tolak" 
                               class="btn btn-danger btn-sm px-3" onclick="return confirm('Tolak permintaan ini?')">
                                <i class="fas fa-times me-1"></i> Tolak
                            </a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Tidak ada permintaan pending saat ini.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>