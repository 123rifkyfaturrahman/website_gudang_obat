<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id_permintaan'];
    $jumlah_baru = $_POST['jumlah_baru'];

    // 1. Ambil data lama
    $query_lama = mysqli_query($koneksi, "SELECT * FROM permintaan_obat WHERE id_permintaan = '$id'");
    $data_lama = mysqli_fetch_assoc($query_lama);
    $id_obat = $data_lama['id_obat'];
    $jumlah_lama = $data_lama['jumlah_permintaan'];

    // 2. Ambil stok obat saat ini di gudang
    $query_stok = mysqli_query($koneksi, "SELECT stok FROM obat WHERE id_obat = '$id_obat'");
    $d_obat = mysqli_fetch_assoc($query_stok);
    $stok_gudang = $d_obat['stok'];

    // 3. Hitung selisih
    // Kembalikan dulu stok lama ke gudang, lalu cek apakah cukup jika dikurangi jumlah baru
    $stok_setelah_dikembalikan = $stok_gudang + $jumlah_lama;

    if ($stok_setelah_dikembalikan < $jumlah_baru) {
        echo "<script>alert('Gagal! Stok di gudang tidak mencukupi untuk perubahan ini.'); window.history.back();</script>";
    } else {
        // 4. Update tabel permintaan_obat
        mysqli_query($koneksi, "UPDATE permintaan_obat SET jumlah_permintaan = '$jumlah_baru' WHERE id_permintaan = '$id'");

        // 5. Update stok di tabel obat
        $stok_akhir = $stok_setelah_dikembalikan - $jumlah_baru;
        mysqli_query($koneksi, "UPDATE obat SET stok = '$stok_akhir' WHERE id_obat = '$id_obat'");

        // 6. Update juga di tabel obat_keluar agar sinkron
        mysqli_query($koneksi, "UPDATE obat_keluar SET jumlah_keluar = '$jumlah_baru' WHERE id_obat = '$id_obat' AND tanggal_keluar = '{$data_lama['tanggal_permintaan']}' LIMIT 1");

        echo "<script>alert('Data berhasil diupdate!'); window.location.href='index.php?page=permintaan_obat';</script>";
    }
}
?>