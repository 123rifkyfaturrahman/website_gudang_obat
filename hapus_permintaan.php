<?php
include 'koneksi.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // 1. Ambil data transaksi sebelum dihapus (untuk tahu jumlah yang harus dibalikin)
    $query_ambil = mysqli_query($koneksi, "SELECT * FROM permintaan_obat WHERE id_permintaan = '$id'");
    $data = mysqli_fetch_array($query_ambil);

    if($data) {
        $id_obat = $data['id_obat'];
        $jumlah  = $data['jumlah_permintaan'];
        $tanggal = $data['tanggal_permintaan'];
        $status  = $data['status'];

        // 2. Eksekusi penghapusan data utama
        $hapus_permintaan = mysqli_query($koneksi, "DELETE FROM permintaan_obat WHERE id_permintaan = '$id'");

        if($hapus_permintaan) {
            
            // 3. LOGIKA KEMBALI STOK: Hanya jalan jika statusnya sudah 'disetujui'
            // (Artinya stok sudah terlanjur dipotong sebelumnya)
            if($status == 'disetujui') {
                
                // A. Update stok di tabel obat (tambah kembali jumlahnya)
                mysqli_query($koneksi, "UPDATE obat SET stok = stok + $jumlah WHERE id_obat = '$id_obat'");

                // B. Hapus riwayat di tabel obat_keluar agar laporan sinkron
                mysqli_query($koneksi, "DELETE FROM obat_keluar 
                                        WHERE id_obat = '$id_obat' 
                                        AND jumlah_keluar = '$jumlah' 
                                        AND tanggal_keluar = '$tanggal' 
                                        LIMIT 1");
            }

            echo "<script>
                    alert('Data dihapus! Stok obat telah dikembalikan ke gudang secara otomatis.');
                    window.location.href='index.php?page=permintaan_obat';
                  </script>";
        }
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.location.href='index.php?page=permintaan_obat';</script>";
    }
} else {
    header("location:index.php?page=permintaan_obat");
}
?>