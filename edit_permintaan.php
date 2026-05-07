<?php
// Ambil ID dari URL
$id_edit = $_GET['id'];

// Ambil data permintaan yang mau diedit
$query_data = mysqli_query($koneksi, "SELECT p.*, o.nama_obat FROM permintaan_obat p 
                                       JOIN obat o ON p.id_obat = o.id_obat 
                                       WHERE p.id_permintaan = '$id_edit'");
$data = mysqli_fetch_array($query_data);

// Jika data tidak ditemukan
if (!$data) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan!</div>";
    exit;
}

// Cek status, jika sudah disetujui/ditolak biasanya tidak boleh diedit lagi
if ($data['status'] !== 'pending') {
    echo "<script>
            alert('Permintaan yang sudah dikonfirmasi tidak dapat diubah!');
            window.location.href='index.php?page=permintaan_obat';
          </script>";
    exit;
}
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow border-0 rounded-lg">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-edit me-2"></i> Edit Permintaan Obat</h6>
                </div>
                <div class="card-body">
                    <form action="proses_edit_permintaan.php" method="POST">
                        <input type="hidden" name="id_permintaan" value="<?= $data['id_permintaan']; ?>">
                        
                        <div class="mb-3">
                            <label class="small mb-1 fw-bold">Nama Obat</label>
                            <input type="text" class="form-control bg-light" value="<?= $data['nama_obat']; ?>" readonly>
                            <small class="text-muted text-info">*Obat tidak dapat diubah, silakan hapus dan buat baru jika salah pilih obat.</small>
                        </div>

                        <div class="mb-4">
                            <label class="small mb-1 fw-bold">Jumlah Permintaan</label>
                            <input type="number" name="jumlah_baru" class="form-control" value="<?= $data['jumlah_permintaan']; ?>" min="1" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php?page=permintaan_obat" class="btn btn-secondary px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>