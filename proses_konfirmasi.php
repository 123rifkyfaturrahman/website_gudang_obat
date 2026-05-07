<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];
$aksi = $_GET['aksi'];

// Ambil data permintaan untuk tahu jumlah obatnya (buat jaga-jaga kalau ditolak)
$query_p = mysqli_query($koneksi, "SELECT * FROM permintaan_obat WHERE id_permintaan = '$id'");
$data = mysqli_fetch_assoc($query_p);
$id_obat = $data['id_obat'];
$jumlah = $data['jumlah_permintaan'];

if ($aksi == 'setuju') {
    // Ubah status jadi disetujui
    mysqli_query($koneksi, "UPDATE permintaan_obat SET status = 'disetujui' WHERE id_permintaan = '$id'");
    echo "<script>alert('Permintaan Disetujui!'); window.location.href='index.php?page=pembina_persetujuan';</script>";

} else if ($aksi == 'tolak') {
    // 1. Ubah status jadi ditolak
    mysqli_query($koneksi, "UPDATE permintaan_obat SET status = 'ditolak' WHERE id_permintaan = '$id'");
    
    // 2. KEMBALIKAN STOK karena tidak jadi keluar
    mysqli_query($koneksi, "UPDATE obat SET stok = stok + $jumlah WHERE id_obat = '$id_obat'");
    
    // 3. Hapus catatan di obat_keluar karena transaksi batal
    mysqli_query($koneksi, "DELETE FROM obat_keluar WHERE id_obat = '$id_obat' AND jumlah_keluar = '$jumlah' LIMIT 1");

    echo "<script>alert('Permintaan Ditolak & Stok dikembalikan.'); window.location.href='index.php?page=pembina_persetujuan';</script>";
}
?>