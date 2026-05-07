<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_obat = $_POST['id_obat'];
    $jumlah_masuk = $_POST['jumlah_masuk'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    
    // Ambil ID User dari session login
    $id_user = $_SESSION['admin']['id_user'] ?? ($_SESSION['user']['id_user'] ?? 1);

    // 1. Simpan ke tabel obat_masuk (sebagai riwayat/log)
    $query_log = "INSERT INTO obat_masuk (id_obat, jumlah_masuk, tanggal_masuk, id_user) 
                  VALUES ('$id_obat', '$jumlah_masuk', '$tanggal_masuk', '$id_user')";
    $insert_log = mysqli_query($koneksi, $query_log);

    if ($insert_log) {
        // 2. LOGIKA UTAMA: Update penambahan stok di tabel obat
        // Menggunakan rumus: Stok Sekarang = Stok Lama + Jumlah Masuk
        $query_update_stok = "UPDATE obat SET stok = stok + $jumlah_masuk WHERE id_obat = '$id_obat'";
        $update_stok = mysqli_query($koneksi, $query_update_stok);

        if ($update_stok) {
            echo "<script>
                    alert('Berhasil! Stok obat telah ditambahkan.');
                    window.location.href='index.php?page=obat_masuk';
                  </script>";
        } else {
            echo "Gagal update stok: " . mysqli_error($koneksi);
        }
    } else {
        echo "Gagal simpan riwayat: " . mysqli_error($koneksi);
    }
}
?>