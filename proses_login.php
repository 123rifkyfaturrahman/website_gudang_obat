<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password']; // Disarankan menggunakan password_verify jika di-hash

    // Query cek user
    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Simpan data ke session sesuai yang dibutuhkan index.php kita
        $_SESSION['user'] = $data; 
        $_SESSION['username'] = $data['username'];
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['role'] = $data['role'];

        header("location:index.php");
    } else {
        // Jika gagal, balik ke login dengan pesan error
        echo "<script>
                alert('Username atau Password salah!');
                window.location.href='login.php';
              </script>";
    }
} else {
    header("location:login.php");
}
?>