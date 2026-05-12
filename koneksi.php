<?php
// koneksi.php
// Konfigurasi koneksi ke database MySQL
$host     = "localhost";
$username = "root";       // Username xampp default
$password = "";           // Password xampp default (kosong)
$database = "pos_klinik"; // Nama database

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek koneksi, jika gagal tampilkan pesan error
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
