<?php
date_default_timezone_set('Asia/Jakarta');
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: booking.php");
    exit;
}

// ambil data dari form
$lapangan_id  = isset($_POST['lapangan_id']) ? (int) $_POST['lapangan_id'] : 0;
$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$no_hp        = trim($_POST['no_hp'] ?? '');
$email        = trim($_POST['email'] ?? '');
$tgl_booking  = trim($_POST['tgl_booking'] ?? '');
$jam_mulai    = trim($_POST['jam_mulai'] ?? '');
$durasi       = isset($_POST['durasi']) ? (int) $_POST['durasi'] : 0;

// validasi input wajib
if ($lapangan_id <= 0 || $nama_lengkap === '' || $no_hp === '' || $email === '' || $tgl_booking === '' || $jam_mulai === '' || $durasi <= 0) {
    $_SESSION['error'] = "Semua kolom wajib diisi dengan benar.";
    header("Location: booking.php");
    exit;
}

// validasi no hp harus angka 10-13 digit
if (!preg_match('/^[0-9]{10,13}$/', $no_hp)) {
    $_SESSION['error'] = "No. HP harus berupa angka (10 sampai 13 digit).";
    header("Location: booking.php");
    exit;
}

// validasi email wajib @gmail.com
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@gmail\.com$/i', $email)) {
    $_SESSION['error'] = "Email harus valid dan menggunakan @gmail.com.";
    header("Location: booking.php");
    exit;
}

// validasi tanggal: minimal hari ini dan hanya di tahun berjalan
$hari_ini       = date('Y-m-d');
$tahun_sekarang = date('Y');
$akhir_tahun    = $tahun_sekarang . '-12-31';

if ($tgl_booking < $hari_ini) {
    $_SESSION['error'] = "Tanggal booking tidak boleh sebelum hari ini.";
    header("Location: booking.php");
    exit;
}

if ($tgl_booking > $akhir_tahun || substr($tgl_booking, 0, 4) !== $tahun_sekarang) {
    $_SESSION['error'] = "Booking hanya tersedia untuk tahun " . $tahun_sekarang . ".";
    header("Location: booking.php");
    exit;
}

// validasi jam mulai (07:00 - 22:00 dan tidak boleh lewat jika hari ini)
if ($jam_mulai < '07:00' || $jam_mulai > '22:00') {
    $_SESSION['error'] = "Jam mulai harus di antara 07:00 sampai 22:00.";
    header("Location: booking.php");
    exit;
}

if ($tgl_booking === $hari_ini && $jam_mulai <= date('H:i')) {
    $_SESSION['error'] = "Jam mulai untuk hari ini harus lebih dari jam sekarang.";
    header("Location: booking.php");
    exit;
}

// cek apakah jadwal bentrok dengan booking lain di lapangan dan tanggal yang sama
$jam_mulai_sql = strlen($jam_mulai) === 5 ? $jam_mulai . ':00' : $jam_mulai;
$stmt_bentrok = mysqli_prepare(
    $conn,
    "select id from bookings
     where lapangan_id = ?
       and tgl_booking = ?
       and status_pembayaran != 'Batal'
       and jam_mulai < addtime(?, sec_to_time(? * 3600))
       and addtime(jam_mulai, sec_to_time(durasi * 3600)) > ?"
);
mysqli_stmt_bind_param($stmt_bentrok, "issis", $lapangan_id, $tgl_booking, $jam_mulai_sql, $durasi, $jam_mulai_sql);
mysqli_stmt_execute($stmt_bentrok);
$hasil_bentrok = mysqli_stmt_get_result($stmt_bentrok);

if (mysqli_num_rows($hasil_bentrok) > 0) {
    $_SESSION['error'] = "Jadwal bentrok! Lapangan sudah dibooking pada jam tersebut.";
    header("Location: booking.php");
    exit;
}

// ambil harga lapangan
$stmt_lap = mysqli_prepare($conn, "select harga_per_jam from lapangan where id = ?");
mysqli_stmt_bind_param($stmt_lap, "i", $lapangan_id);
mysqli_stmt_execute($stmt_lap);
$res_lap = mysqli_stmt_get_result($stmt_lap);
$lapangan = mysqli_fetch_assoc($res_lap);

if (!$lapangan) {
    $_SESSION['error'] = "Lapangan tidak ditemukan.";
    header("Location: booking.php");
    exit;
}

$total_harga = $lapangan['harga_per_jam'] * $durasi;

// cek apakah user sudah ada berdasarkan email
$stmt_user = mysqli_prepare($conn, "select id from users where email = ?");
mysqli_stmt_bind_param($stmt_user, "s", $email);
mysqli_stmt_execute($stmt_user);
$res_user = mysqli_stmt_get_result($stmt_user);
$existing_user = mysqli_fetch_assoc($res_user);

if ($existing_user) {
    $user_id = $existing_user['id'];
} else {
    $stmt_new_user = mysqli_prepare($conn, "insert into users (nama_lengkap, no_hp, email) values (?, ?, ?)");
    mysqli_stmt_bind_param($stmt_new_user, "sss", $nama_lengkap, $no_hp, $email);
    mysqli_stmt_execute($stmt_new_user);
    $user_id = mysqli_insert_id($conn);
}

// simpan booking ke database
$status = "Pending";
$stmt_booking = mysqli_prepare(
    $conn,
    "insert into bookings (lapangan_id, user_id, tgl_booking, jam_mulai, durasi, total_harga, status_pembayaran) values (?, ?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt_booking, "iissids", $lapangan_id, $user_id, $tgl_booking, $jam_mulai, $durasi, $total_harga, $status);

if (mysqli_stmt_execute($stmt_booking)) {
    $_SESSION['pesan'] = "Booking Berhasil!";
} else {
    $_SESSION['error'] = "Gagal menyimpan booking.";
}

header("Location: booking.php");
exit;
?>
