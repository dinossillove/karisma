<?php
// koneksi ke database mysql
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_booking_lapangan";

// gunakan config.local.php jika ada (agar password lokal tidak ikut ke GitHub)
if (file_exists(__DIR__ . '/config.local.php')) {
    include __DIR__ . '/config.local.php';
}

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
