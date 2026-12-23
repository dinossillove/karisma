<?php
date_default_timezone_set('Asia/Jakarta');
session_start();
include 'koneksi.php';

$hari_ini    = date('Y-m-d');
$akhir_tahun = date('Y') . '-12-31';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// proses update saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id                = (int) ($_POST['id'] ?? 0);
    $lapangan_id       = (int) ($_POST['lapangan_id'] ?? 0);
    $tgl_booking       = trim($_POST['tgl_booking'] ?? '');
    $jam_mulai         = trim($_POST['jam_mulai'] ?? '');
    $durasi            = (int) ($_POST['durasi'] ?? 1);
    $status_pembayaran = trim($_POST['status_pembayaran'] ?? 'Pending');

    // cek jadwal bentrok dengan booking lain (kecuali id booking ini sendiri)
    if ($status_pembayaran !== 'Batal') {
        $jam_mulai_sql = strlen($jam_mulai) === 5 ? $jam_mulai . ':00' : $jam_mulai;
        $stmt_bentrok = mysqli_prepare(
            $conn,
            "select id from bookings
             where lapangan_id = ?
               and tgl_booking = ?
               and id != ?
               and status_pembayaran != 'Batal'
               and jam_mulai < addtime(?, sec_to_time(? * 3600))
               and addtime(jam_mulai, sec_to_time(durasi * 3600)) > ?"
        );
        mysqli_stmt_bind_param($stmt_bentrok, "isisis", $lapangan_id, $tgl_booking, $id, $jam_mulai_sql, $durasi, $jam_mulai_sql);
        mysqli_stmt_execute($stmt_bentrok);
        if (mysqli_num_rows(mysqli_stmt_get_result($stmt_bentrok)) > 0) {
            $_SESSION['error'] = "Jadwal bentrok dengan booking lain di lapangan & jam tersebut.";
            header("Location: edit_booking.php?id=" . $id);
            exit;
        }
    }

    // hitung ulang total harga
    $stmt_lap = mysqli_prepare($conn, "select harga_per_jam from lapangan where id = ?");
    mysqli_stmt_bind_param($stmt_lap, "i", $lapangan_id);
    mysqli_stmt_execute($stmt_lap);
    $lap = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_lap));
    $total_harga = $lap ? ($lap['harga_per_jam'] * $durasi) : 0;

    $stmt_update = mysqli_prepare(
        $conn,
        "update bookings set lapangan_id = ?, tgl_booking = ?, jam_mulai = ?, durasi = ?, total_harga = ?, status_pembayaran = ? where id = ?"
    );
    mysqli_stmt_bind_param($stmt_update, "issidsi", $lapangan_id, $tgl_booking, $jam_mulai, $durasi, $total_harga, $status_pembayaran, $id);
    mysqli_stmt_execute($stmt_update);

    $_SESSION['pesan'] = "Data booking berhasil diperbarui.";
    header("Location: admin.php");
    exit;
}

// ambil data booking yang akan diedit
$stmt = mysqli_prepare($conn, "select * from bookings where id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$booking) {
    header("Location: admin.php");
    exit;
}

$q_lap = mysqli_query($conn, "select * from lapangan order by nama_lapangan asc");
$daftar_lapangan = mysqli_fetch_all($q_lap, MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Booking #<?php echo $booking['id']; ?> — CiaSport</title>
  <link rel="icon" type="image/png" href="images/ciasport-logo.png" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <nav class="site-nav">
    <div class="wrap nav-inner">
      <a href="index.php" class="brand-link">
        <img src="images/ciasport-logo.png" alt="CiaSport" class="brand-logo" />
      </a>
      <div class="nav-links">
        <a href="index.php">Lapangan</a>
        <a href="jadwal.php">Jadwal</a>
        <a href="booking.php">Booking</a>
        <a href="admin.php" class="active">Admin</a>
      </div>
    </div>
  </nav>

  <!-- Band Pink: Banner -->
  <div class="band-pink">
    <header class="page-banner">
      <div class="wrap">
        <h1 class="banner-title">Edit Booking #<?php echo $booking['id']; ?></h1>
        <p class="banner-desc">Perbarui jadwal, durasi, atau status pembayaran pemesanan.</p>
      </div>
    </header>
  </div>

  <!-- Band Putih: Form Edit -->
  <main class="band-white section-block">
    <div class="wrap">
      <div class="form-container">
        <?php if (isset($_SESSION['error'])) : ?>
          <div class="notice notice-error">
            <?php
            echo htmlspecialchars($_SESSION['error']);
            unset($_SESSION['error']);
            ?>
          </div>
        <?php endif; ?>

        <form action="edit_booking.php" method="post">
          <input type="hidden" name="id" value="<?php echo $booking['id']; ?>" />

          <div class="form-group">
            <label for="lapangan_id">Lapangan</label>
            <select id="lapangan_id" name="lapangan_id" required>
              <?php foreach ($daftar_lapangan as $lap) : ?>
                <option
                  value="<?php echo $lap['id']; ?>"
                  <?php echo ($lap['id'] == $booking['lapangan_id']) ? 'selected' : ''; ?>
                >
                  <?php echo htmlspecialchars($lap['nama_lapangan']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="tgl_booking">Tanggal Booking (Tahun <?php echo date('Y'); ?>)</label>
              <input
                type="date"
                id="tgl_booking"
                name="tgl_booking"
                min="<?php echo $hari_ini; ?>"
                max="<?php echo $akhir_tahun; ?>"
                value="<?php echo htmlspecialchars($booking['tgl_booking']); ?>"
                required
              />
            </div>

            <div class="form-group">
              <label for="jam_mulai">Jam Mulai (07:00 – 22:00)</label>
              <input
                type="time"
                id="jam_mulai"
                name="jam_mulai"
                min="07:00"
                max="22:00"
                value="<?php echo substr($booking['jam_mulai'], 0, 5); ?>"
                required
              />
            </div>

            <div class="form-group">
              <label for="durasi">Durasi (Jam)</label>
              <input type="number" id="durasi" name="durasi" min="1" max="8" value="<?php echo (int) $booking['durasi']; ?>" required />
            </div>
          </div>

          <div class="form-group">
            <label for="status_pembayaran">Status Pembayaran</label>
            <select id="status_pembayaran" name="status_pembayaran">
              <option value="Pending" <?php echo ($booking['status_pembayaran'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
              <option value="Lunas" <?php echo ($booking['status_pembayaran'] == 'Lunas') ? 'selected' : ''; ?>>Lunas</option>
              <option value="Batal" <?php echo ($booking['status_pembayaran'] == 'Batal') ? 'selected' : ''; ?>>Batal</option>
            </select>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
            <a href="admin.php" class="btn-outline">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </main>

  <footer class="band-soft-pink site-footer">
    <div class="wrap footer-inner">
      <img src="images/ciasport-logo.png" alt="CiaSport" class="footer-logo" />
      <p class="footer-copy">© 2026 CiaSport — Sistem Booking Lapangan (PHP &amp; MySQL)</p>
    </div>
  </footer>
</body>
</html>
