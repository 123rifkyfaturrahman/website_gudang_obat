<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "gudang_obat_asrama"
);

if (!$koneksi) {
    die("Koneksi database gagal");
}

?>