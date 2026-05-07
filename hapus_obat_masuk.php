<?php
// Pastikan file ini dipanggil melalui index.php dan koneksi sudah ada
// Jika tidak, aktifkan include "koneksi.php" di bawah ini
// include "koneksi.php";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    // 1. Ambil detail data yang akan dihapus untuk menyesuaikan stok
    $cek_data = mysqli_query($koneksi, "SELECT * FROM obat_masuk WHERE id_obat_masuk = '$id'");
    $data = mysqli_fetch_assoc($cek_data);

    if ($data) {
        $id_obat = $data['id_obat'];
        $jumlah = $data['jumlah_masuk'];

        // 2. Mulai proses hapus & update stok
        // Kita kurangi stok obat tersebut karena transaksi masuknya dibatalkan/dihapus
        $update_stok = mysqli_query($koneksi, "UPDATE obat SET stok = stok - $jumlah WHERE id_obat = '$id_obat'");
        
        if ($update_stok) {
            // 3. Hapus record dari tabel obat_masuk
            $hapus = mysqli_query($koneksi, "DELETE FROM obat_masuk WHERE id_obat_masuk = '$id'");

            if ($hapus) {
                echo "<script>
                    alert('Data berhasil dihapus dan stok telah disesuaikan.');
                    window.location='index.php?page=obat_masuk';
                </script>";
            } else {
                echo "<script>
                    alert('Gagal menghapus riwayat.');
                    window.location='index.php?page=obat_masuk';
                </script>";
            }
        } else {
            echo "<script>
                alert('Gagal menyesuaikan stok.');
                window.location='index.php?page=obat_masuk';
            </script>";
        }
    } else {
        echo "<script>
            alert('Data tidak ditemukan.');
            window.location='index.php?page=obat_masuk';
        </script>";
    }
} else {
    echo "<script>window.location='index.php?page=obat_masuk';</script>";
}