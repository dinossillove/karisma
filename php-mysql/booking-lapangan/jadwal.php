<?php
include 'koneksi.php';

// ambil semua data booking beserta nama user dan lapangan
$sql = "select bookings.*, users.nama_lengkap, lapangan.nama_lapangan
        from bookings
        inner join users on bookings.user_id = users.id
        inner join lapangan on bookings.lapangan_id = lapangan.id
        order by bookings.tgl_booking desc, bookings.jam_mulai asc";

$query = mysqli_query($conn, $sql);
$daftar_booking = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Jadwal Booking — CiaSport</title>
  <link rel="icon" type="image/png" href="images/ciasport-logo.png" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <!-- Band Pink: Navbar & Banner -->
  <div class="band-pink">
    <nav class="site-nav">
      <div class="wrap nav-inner">
        <a href="index.php" class="brand-link">
          <img src="images/ciasport-logo.png" alt="CiaSport" class="brand-logo" />
        </a>
        <div class="pill-nav">
          <a href="index.php">Lapangan</a>
          <a href="jadwal.php" class="active">Jadwal</a>
          <a href="booking.php">Booking</a>
          <a href="admin.php">Admin</a>
        </div>
      </div>
    </nav>

    <header class="page-banner">
      <div class="wrap">
        <h1 class="banner-title">Jadwal Booking</h1>
        <p class="banner-desc">Daftar seluruh pemesanan lapangan yang tercatat di CiaSport.</p>
      </div>
    </header>
  </div>

  <!-- Band Putih: Tabel Jadwal -->
  <main class="band-white section-block">
    <div class="wrap">
      <div class="table-scroll">
        <table class="clean-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Pemesan</th>
              <th>Lapangan</th>
              <th>Tanggal</th>
              <th>Jam Mulai</th>
              <th>Durasi</th>
              <th>Total Harga</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            foreach ($daftar_booking as $row) :
              // atur warna teks status dengan if-else
              $status = $row['status_pembayaran'];
              if ($status == 'Lunas') {
                  $class_status = 'status-lunas';
              } elseif ($status == 'Batal') {
                  $class_status = 'status-batal';
              } else {
                  $class_status = 'status-pending';
              }

              $total_format = "Rp " . number_format($row['total_harga'], 0, ',', '.');
            ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['nama_lapangan']); ?></td>
                <td><?php echo htmlspecialchars($row['tgl_booking']); ?></td>
                <td><?php echo substr($row['jam_mulai'], 0, 5); ?></td>
                <td><?php echo $row['durasi'] . " jam"; ?></td>
                <td><?php echo $total_format; ?></td>
                <td>
                  <span class="status-label <?php echo $class_status; ?>">
                    <span class="status-dot"></span>
                    <?php echo htmlspecialchars($status); ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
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
