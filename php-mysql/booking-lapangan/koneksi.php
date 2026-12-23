<?php
// koneksi ke database mysql
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_booking_lapangan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
