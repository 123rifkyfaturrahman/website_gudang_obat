<?php
// Ambil ID dari URL
$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// 1. Cek riwayat di SEMUA tabel yang berhubungan
$cek_masuk     = mysqli_query($koneksi, "SELECT id_obat FROM obat_masuk WHERE id_obat = '$id'");
$cek_keluar    = mysqli_query($koneksi, "SELECT id_obat FROM obat_keluar WHERE id_obat = '$id'");
$cek_permintaan = mysqli_query($koneksi, "SELECT id_obat FROM permintaan_obat WHERE id_obat = '$id'");

// 2. Jika ditemukan di salah satu tabel riwayat, blokir penghapusan
if (mysqli_num_rows($cek_masuk) > 0 || 
    mysqli_num_rows($cek_keluar) > 0 || 
    mysqli_num_rows($cek_permintaan) > 0) {
    
    echo "<script>
        alert('Gagal Menghapus! Obat ini masih memiliki riwayat di data Masuk, Keluar, atau Permintaan. Jika ingin menghapus, hapus dulu riwayat transaksi terkait obat ini.');
        window.location='index.php?page=obat';
    </script>";

} else {
    // 3. Jika benar-benar bersih, baru boleh hapus
    $hapus = mysqli_query($koneksi, "DELETE FROM obat WHERE id_obat = '$id'");
    
    if ($hapus) {
        echo "<script>
            alert('Data obat berhasil dihapus.');
            window.location='index.php?page=obat';
        </script>";
    } else {
        echo "<script>
            alert('Terjadi kesalahan database saat menghapus.');
            window.location='index.php?page=obat';
        </script>";
    }
}
?>