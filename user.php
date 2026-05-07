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

<div class="col-12">

<div class="card shadow mb-4">

<div class="card-header py-3">

<h6 class="m-0 font-weight-bold text-success">
Data User
</h6>

</div>

<div class="card-body">

<table class="table table-bordered">

<thead class="bg-success text-white">

<tr>
<th>No</th>
<th>Username</th>
<th>Role</th>

</tr>   

</thead>

<tbody>

<?php

$no=1;

$query=mysqli_query($koneksi,"
SELECT * FROM user
");

while($data=mysqli_fetch_array($query)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $data['username'] ?></td>

<td>

<?php if($data['role']=="admin"){ ?>

<span class="badge badge-success">Admin</span>

<?php } else { ?>

<span class="badge badge-info">Petugas</span>

<?php } ?>

</td>



</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>