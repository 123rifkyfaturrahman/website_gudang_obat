<?php
include "koneksi.php";

// Query daftar obat untuk dropdown
$obat = mysqli_query($koneksi, "SELECT * FROM obat ORDER BY nama_obat ASC");

// Ambil ID User dari session agar otomatis (tidak perlu pilih di dropdown)
$id_user_login = $_SESSION['admin']['id_user'] ?? ($_SESSION['user']['id_user'] ?? 1);
?>

<div class="col-lg-6 mx-auto"> <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success">
            <h6 class="m-0 font-weight-bold text-white">Tambah Obat Masuk</h6>
        </div>

        <div class="card-body">
            <form method="POST">
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Nama Obat</label>
                    <select name="id_obat" class="form-control select2" required>
                        <option value="">-- Pilih Obat --</option>
                        <?php while($o = mysqli_fetch_array($obat)){ ?>
                            <option value="<?= $o['id_obat'] ?>"><?= $o['nama_obat'] ?> (Stok: <?= $o['stok'] ?>)</option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Jumlah Masuk</label>
                    <input type="number" name="jumlah_masuk" class="form-control" placeholder="0" min="1" required>
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php?page=obat_masuk" class="btn btn-secondary px-4">Kembali</a>
                    <button type="submit" name="simpan" class="btn btn-success px-4">Simpan & Update Stok</button>
                </div>
            </form>

            <?php
            if(isset($_POST['simpan'])){
                $id_obat = $_POST['id_obat'];
                $jumlah = intval($_POST['jumlah_masuk']);
                $tanggal = $_POST['tanggal_masuk'];
                // Menggunakan ID User dari session
                $user_id = $id_user_login;

                // 1. Simpan ke tabel obat_masuk
                $insert = mysqli_query($koneksi, "INSERT INTO obat_masuk (id_obat, id_user, jumlah_masuk, tanggal_masuk)
                                                 VALUES('$id_obat', '$user_id', '$jumlah', '$tanggal')");

                if($insert){
                    // 2. Update stok obat (Ditambah)
                    mysqli_query($koneksi, "UPDATE obat SET stok = stok + $jumlah WHERE id_obat = '$id_obat'");

                    echo "<script>
                        alert('Berhasil! Stok telah diperbarui.');
                        window.location='index.php?page=obat_masuk';
                    </script>";
                }
            }
            ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4'
    });
});
</script>