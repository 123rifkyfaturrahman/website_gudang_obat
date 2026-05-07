<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query($koneksi,"
    SELECT * FROM obat_masuk WHERE id_obat_masuk='$id'
"));

$obat = mysqli_query($koneksi, "SELECT * FROM obat ORDER BY nama_obat ASC");
$user = mysqli_query($koneksi, "SELECT * FROM user ORDER BY username ASC");
?>

<div class="col-12">

<div class="card shadow mb-4">
<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-success">Edit Obat Masuk</h6>
</div>

<div class="card-body">

<form method="POST">

    <label>Nama Obat</label>
    <select name="id_obat" class="form-control">
        <?php while($o = mysqli_fetch_array($obat)){ ?>
            <option value="<?= $o['id_obat'] ?>" 
                <?= $o['id_obat'] == $data['id_obat'] ? 'selected' : '' ?>>
                <?= $o['nama_obat'] ?>
            </option>
        <?php } ?>
    </select>
    <br>

    <label>Jumlah Masuk</label>
    <input type="number" name="jumlah_masuk" class="form-control" value="<?= $data['jumlah_masuk'] ?>">
    <br>

    <label>Tanggal Masuk</label>
    <input type="date" name="tanggal_masuk" class="form-control" value="<?= $data['tanggal_masuk'] ?>">
    <br>

    <label>User</label>
    <select name="id_user" class="form-control">
        <?php while($u = mysqli_fetch_array($user)){ ?>
            <option value="<?= $u['id_user'] ?>" 
                <?= $u['id_user'] == $data['id_user'] ? 'selected' : '' ?>>
                <?= $u['username'] ?>
            </option>
        <?php } ?>
    </select>
    <br>

    <button type="submit" name="update" class="btn btn-success">Update</button>

</form>

<?php
if(isset($_POST['update'])){

    // 1. Ambil data lama (id_obat lama & jumlah lama)
    $lama = mysqli_fetch_array(mysqli_query($koneksi,"
        SELECT id_obat, jumlah_masuk 
        FROM obat_masuk 
        WHERE id_obat_masuk='$id'
    "));

    // 2. Kembalikan stok lama (menghapus efek input lama)
    mysqli_query($koneksi, "
        UPDATE obat SET stok = stok - '$lama[jumlah_masuk]' 
        WHERE id_obat='$lama[id_obat]'
    ");

    // 3. Tambahkan stok baru (berdasarkan input terbaru)
    mysqli_query($koneksi, "
        UPDATE obat SET stok = stok + '$_POST[jumlah_masuk]' 
        WHERE id_obat='$_POST[id_obat]'
    ");

    // 4. Update data utama obat_masuk
    mysqli_query($koneksi,"
        UPDATE obat_masuk SET
            id_obat='$_POST[id_obat]',
            jumlah_masuk='$_POST[jumlah_masuk]',
            tanggal_masuk='$_POST[tanggal_masuk]',
            id_user='$_POST[id_user]'   
        WHERE id_obat_masuk='$id'
    ");

    echo "<script>alert('Data berhasil diupdate');window.location='index.php?page=obat_masuk'</script>";
}
?>

</div>
</div>
</div>