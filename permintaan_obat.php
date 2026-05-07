<?php
// Cek jika yang login bukan petugas
if ($_SESSION['role'] !== 'petugas') {
    echo "<script>
            alert('Akses Ditolak! Anda tidak memiliki izin untuk mengelola data.');
            window.location.href='index.php';
          </script>";
    exit;
}
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
    
    .main-container { font-family: 'Inter', sans-serif; background-color: #f8f9fc; }
    
    /* Card Styling */
    .glass-card {
        background: white;
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        transition: 0.3s;
    }

    /* Form Styling */
    .custom-input {
        background-color: #f1f3f9;
        border: 2px solid transparent;
        border-radius: 12px;
        padding: 12px 15px;
        transition: 0.3s;
        font-weight: 600;
    }
    .custom-input:focus {
        background-color: white;
        border-color: #4e73df;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1);
        outline: none;
    }

    /* Button Styling */
    .btn-send {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        border: none;
        border-radius: 12px;
        padding: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        transition: 0.3s;
    }
    .btn-send:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(78, 115, 223, 0.3);
    }

    /* Badge & Table */
    .status-badge {
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
    }
    .table thead th {
        border: none;
        background: #f8f9fc;
        color: #858796;
        font-size: 0.7rem;
        letter-spacing: 1px;
    }
</style>

<div class="container-fluid main-container py-4">
    <div class="row">
        
        <div class="col-lg-5 mb-4">
            <div class="card glass-card p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                        <i class="fas fa-hand-holding-medical"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold m-0 text-dark">Form Permintaan</h5>
                        <small class="text-muted">Input kebutuhan obat asrama</small>
                    </div>
                </div>

                <form action="proses_permintaan.php" method="POST">
                    <div class="mb-3">
                        <label class="small fw-bold text-dark mb-1">Pilih Obat</label>
                        <select name="id_obat" class="form-control custom-input shadow-none" required>
                            <option value="">-- Pilih Obat --</option>
                            <?php
                            $obat_query = mysqli_query($koneksi, "SELECT * FROM obat WHERE stok > 0");
                            while($o = mysqli_fetch_array($obat_query)) {
                                echo "<option value='".$o['id_obat']."'>".$o['nama_obat']." (Sisa: ".$o['stok'].")</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-dark mb-1">Jumlah</label>
                        <input type="number" name="jumlah_permintaan" class="form-control custom-input shadow-none" placeholder="Masukkan jumlah..." min="1" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-send w-100">
                        Kirim Permintaan <i class="fas fa-paper-plane ms-2"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card glass-card h-100">
                <div class="p-4 d-flex justify-content-between align-items-center border-bottom bg-light" style="border-radius: 20px 20px 0 0;">
                    <h6 class="fw-bold m-0 text-dark">Riwayat Permintaan Terbaru</h6>
                    <span class="badge bg-white text-primary shadow-sm px-3 py-2" style="border-radius: 10px;">5 Terakhir</span>
                </div>
                
                <div class="table-responsive">
                    <table class="table align-middle m-0">
                        <thead>
                            <tr class="text-center">
                                <th class="text-start ps-4">OBAT & TANGGAL</th>
                                <th>JUMLAH</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
    <?php
    $query = mysqli_query($koneksi, "SELECT p.*, o.nama_obat 
                                     FROM permintaan_obat p 
                                     JOIN obat o ON p.id_obat = o.id_obat 
                                     ORDER BY p.id_permintaan DESC LIMIT 10");

    if(mysqli_num_rows($query) > 0) {
        while($p = mysqli_fetch_array($query)) {
            $status = strtolower($p['status']);
            $badge = ($status == 'disetujui') ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning';
    ?>
    <tr>
        <td class="ps-4 py-3">
            <div class="fw-bold text-dark"><?= htmlspecialchars($p['nama_obat']); ?></div>
            <div class="text-muted small"><?= date('d/m/Y', strtotime($p['tanggal_permintaan'])); ?></div>
        </td>
        <td class="text-center fw-bold"><?= $p['jumlah_permintaan']; ?></td>
        <td class="text-center">
            <span class="status-badge <?= $badge; ?>"><?= $status; ?></span>
        </td>
        <td class="text-center">
            <a href="index.php?page=edit_permintaan&id=<?= $p['id_permintaan']; ?>" class="btn btn-sm btn-light text-primary border shadow-sm">
                <i class="fas fa-edit"></i>
            </a>
            
            <a href="hapus_permintaan.php?id=<?= $p['id_permintaan']; ?>" 
               class="btn btn-sm btn-light text-danger border shadow-sm" 
               onclick="return confirm('Apakah Anda yakin ingin menghapus data ini? Stok tidak akan kembali otomatis jika data dihapus manual.')">
                <i class="fas fa-trash"></i>
            </a>
        </td>
    </tr>
    <?php 
        } 
    } 
    ?>
</tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>