<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_obat = $_POST['id_obat'];
    $jumlah_diminta = $_POST['jumlah_permintaan'];
    $tanggal = date('Y-m-d');

    // Ambil ID User dari session login
    // Pastikan session 'id_user' sudah di-set saat proses login
    $id_user_login = $_SESSION['id_user'] ?? 1; 

    // 1. Ambil data stok saat ini
    $query_stok = mysqli_query($koneksi, "SELECT nama_obat, stok FROM obat WHERE id_obat = '$id_obat'");
    $data_obat = mysqli_fetch_assoc($query_stok);
    
    if (!$data_obat) {
        echo "<script>alert('Obat tidak ditemukan!'); window.location.href='index.php?page=permintaan_obat';</script>";
        exit;
    }

    $stok_sekarang = $data_obat['stok'];
    $nama_obat = $data_obat['nama_obat'];

    // 2. Validasi stok (Sesuai Flowchart: Cek Stok)
    if ($stok_sekarang < $jumlah_diminta) {
        echo "<script>alert('Gagal! Stok $nama_obat tidak mencukupi. Sisa stok: $stok_sekarang'); window.location.href='index.php?page=permintaan_obat';</script>";
    } else {
        // 3. Simpan ke permintaan_obat dengan status PENDING
        $status = 'pending'; 
        
        // Menambahkan id_user agar riwayat permintaan tercatat siapa pemintanya
        $query_insert = "INSERT INTO permintaan_obat (id_obat, id_user, jumlah_permintaan, tanggal_permintaan, status) 
                         VALUES ('$id_obat', '$id_user_login', '$jumlah_diminta', '$tanggal', '$status')";
        
        $insert_permintaan = mysqli_query($koneksi, $query_insert);

        if ($insert_permintaan) {
            // 4. Update stok obat (Sesuai Flowchart: Kurangi Stok)
            $stok_baru = $stok_sekarang - $jumlah_diminta;
            mysqli_query($koneksi, "UPDATE obat SET stok = '$stok_baru' WHERE id_obat = '$id_obat'");

            // 5. Catat ke tabel obat_keluar (Sesuai Flowchart: Catat Obat Keluar)
            $insert_keluar = mysqli_query($koneksi, "INSERT INTO obat_keluar (id_obat, id_user, jumlah_keluar, tanggal_keluar) 
                                                     VALUES ('$id_obat', '$id_user_login', '$jumlah_diminta', '$tanggal')");

            if (!$insert_keluar) {
                die("Error Catat Obat Keluar: " . mysqli_error($koneksi));
            }

            echo "<script>
                    alert('Berhasil! Permintaan dikirim dengan status PENDING dan stok telah dikurangi.');
                    window.location.href='index.php?page=permintaan_obat';
                  </script>";
        } else {
            die("Error Simpan Permintaan: " . mysqli_error($koneksi));
        }
    }
} else {
    // Jika diakses langsung tanpa POST
    header("location: index.php?page=permintaan_obat");
}
?>