<?php
// Pastikan koneksi tersedia
global $koneksi;

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM obat WHERE id_obat = '$id'");
$data = mysqli_fetch_array($query);

// Jika tombol simpan ditekan
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_obat']);
    $tgl  = $_POST['tanggal_kadaluarsa'];

    $update = mysqli_query($koneksi, "UPDATE obat SET nama_obat='$nama', tanggal_kadaluarsa='$tgl' WHERE id_obat='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php?page=obat';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<div class="row">
    <div class="col-lg-6 mx-auto">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-success">
                <h6 class="m-0 font-weight-bold text-white">Edit Data Obat</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Nama Obat</label>
                        <input type="text" name="nama_obat" class="form-control" value="<?= htmlspecialchars($data['nama_obat']) ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Stok (Read-only)</label>
                        <input type="text" class="form-control bg-light" value="<?= $data['stok'] ?>" readonly>
                        <small class="text-muted text-italic">*Gunakan menu Obat Masuk/Keluar untuk mengubah stok.</small>
                    </div>

                    <div class="form-group mb-4">
                        <label class="font-weight-bold">Tanggal Kadaluarsa</label>
                        <input type="date" name="tanggal_kadaluarsa" class="form-control" value="<?= $data['tanggal_kadaluarsa'] ?>" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php?page=obat" class="btn btn-secondary px-4">Kembali</a>
                        <button type="submit" name="update" class="btn btn-success px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>