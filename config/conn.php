<?php
// Konfigurasi koneksi
$host     = "localhost";
$user     = "root";
$password = "";
$database = "qnet";

// Membuat koneksi ke MySQL
$conn = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Optional: set charset ke UTF-8
mysqli_set_charset($conn, "utf8");

// echo "Koneksi berhasil!"; // buat debugging kalau perlu
?>
