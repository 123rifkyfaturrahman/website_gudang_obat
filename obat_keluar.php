<?php
include "koneksi.php";
?>

<div class="col-12">

<div class="card shadow mb-4">

<div class="card-header py-3">

<h6 class="m-0 font-weight-bold text-success">
Data Obat Keluar
</h6>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered">

<thead class="bg-success text-white">

<tr>
<th>No</th>
<th>Nama Obat</th>
<th>Jumlah Keluar</th>
<th>Tanggal Keluar</th>
<th>User</th>
</tr>

</thead>

<tbody>

<?php

$no=1;

$query=mysqli_query($koneksi,"

SELECT
obat_keluar.*,
obat.nama_obat,
user.username

FROM obat_keluar

JOIN obat
ON obat_keluar.id_obat=obat.id_obat

JOIN user
ON obat_keluar.id_user=user.id_user

");

while($data=mysqli_fetch_array($query)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $data['nama_obat'] ?></td>

<td><?= $data['jumlah_keluar'] ?></td>

<td><?= $data['tanggal_keluar'] ?></td>

<td><?= $data['username'] ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>