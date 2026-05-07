<?php
include "koneksi.php";

if(isset($_POST['simpan'])){
    mysqli_query($koneksi, "
        INSERT INTO obat (nama_obat, stok, tanggal_kadaluarsa)
        VALUES ('$_POST[nama_obat]', '$_POST[stok]', '$_POST[tanggal_kadaluarsa]')
    ");

    echo "<script>
        alert('Obat berhasil ditambahkan');
        window.location='index.php?page=obat';
    </script>";
}
?>

<div class="col-12">
<div class="card shadow mb-4">

<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-success">Tambah Obat</h6>
</div>

<div class="card-body">

<form method="POST">

    <label>Nama Obat</label>
    <input type="text" name="nama_obat" class="form-control" required>
    <br>

    <label>Stok Awal</label>
    <input type="number" name="stok" class="form-control" value="0" required>
    <br>

    <label>Tanggal Kadaluarsa</label>
    <input type="date" name="tanggal_kadaluarsa" class="form-control" required>
    <br>

    <button type="submit" name="simpan" class="btn btn-success">
        Simpan
    </button>

</form>

</div>
</div>
</div>