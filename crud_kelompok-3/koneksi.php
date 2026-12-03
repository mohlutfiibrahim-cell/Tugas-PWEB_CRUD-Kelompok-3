<?php
// Konfigurasi koneksi ke database db_kampus
$host = "localhost";
$user = "root";
$pass = ""; // Ubah jika password root MySQL sudah diganti
$db   = "db_kampus4";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>