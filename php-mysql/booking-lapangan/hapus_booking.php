<?php
session_start();
include 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    // hapus data booking berdasarkan id
    $stmt = mysqli_prepare($conn, "delete from bookings where id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $_SESSION['pesan'] = "Data booking berhasil dihapus.";
}

header("Location: admin.php");
exit;
?>
