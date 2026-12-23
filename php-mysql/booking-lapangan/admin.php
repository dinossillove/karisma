<?php
session_start();
include 'koneksi.php';

// fitur pencarian
$cari = trim($_GET['cari'] ?? '');

if ($cari !== '') {
    $keyword = "%" . $cari . "%";
    $stmt = mysqli_prepare(
        $conn,
        "select bookings.*, users.nama_lengkap, lapangan.nama_lapangan
         from bookings
         inner join users on bookings.user_id = users.id
         inner join lapangan on bookings.lapangan_id = lapangan.id
         where users.nama_lengkap like ? or lapangan.nama_lapangan like ?
         order by bookings.id desc"
    );
    mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $daftar_booking = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
    $query = mysqli_query(
        $conn,
        "select bookings.*, users.nama_lengkap, lapangan.nama_lapangan
         from bookings
         inner join users on bookings.user_id = users.id
         inner join lapangan on bookings.lapangan_id = lapangan.id
         order by bookings.id desc"
    );
    $daftar_booking = mysqli_fetch_all($query, MYSQLI_ASSOC);
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Booking — CiaSport</title>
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
          <a href="jadwal.php">Jadwal</a>
          <a href="booking.php">Booking</a>
          <a href="admin.php" class="active">Admin</a>
        </div>
      </div>
    </nav>

    <header class="page-banner">
      <div class="wrap">
        <h1 class="banner-title">Manajemen Booking</h1>
        <p class="banner-desc">Kelola, cari, perbarui status, dan hapus data pemesanan lapangan.</p>
      </div>
    </header>
  </div>

  <!-- Band Putih: Pencarian & Tabel Admin -->
  <main class="band-white section-block">
    <div class="wrap">
      <?php if (isset($_SESSION['pesan'])) : ?>
        <div class="notice notice-success">
          <?php
          echo htmlspecialchars($_SESSION['pesan']);
          unset($_SESSION['pesan']);
          ?>
        </div>
      <?php endif; ?>

      <form action="admin.php" method="get" class="search-bar">
        <input
          type="text"
          name="cari"
          placeholder="Cari nama pemesan atau lapangan..."
          value="<?php echo htmlspecialchars($cari); ?>"
        />
        <button type="submit" class="btn-primary">Cari</button>
        <?php if ($cari !== '') : ?>
          <a href="admin.php" class="btn-outline">Reset</a>
        <?php endif; ?>
      </form>

      <div class="table-scroll">
        <table class="clean-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Pemesan</th>
              <th>Lapangan</th>
              <th>Tanggal</th>
              <th>Jam</th>
              <th>Durasi</th>
              <th>Total</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($daftar_booking) === 0) : ?>
              <tr>
                <td colspan="9">Data booking tidak ditemukan.</td>
              </tr>
            <?php else : ?>
              <?php foreach ($daftar_booking as $row) :
                $status = $row['status_pembayaran'];
                if ($status == 'Lunas') {
                    $class_status = 'status-lunas';
                } elseif ($status == 'Batal') {
                    $class_status = 'status-batal';
                } else {
                    $class_status = 'status-pending';
                }
              ?>
                <tr>
                  <td>#<?php echo $row['id']; ?></td>
                  <td><strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong></td>
                  <td><?php echo htmlspecialchars($row['nama_lapangan']); ?></td>
                  <td><?php echo htmlspecialchars($row['tgl_booking']); ?></td>
                  <td><?php echo substr($row['jam_mulai'], 0, 5); ?></td>
                  <td><?php echo $row['durasi']; ?> jam</td>
                  <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                  <td>
                    <span class="status-label <?php echo $class_status; ?>">
                      <span class="status-dot"></span>
                      <?php echo htmlspecialchars($status); ?>
                    </span>
                  </td>
                  <td>
                    <div class="icon-actions">
                      <!-- ikon pena untuk edit -->
                      <a
                        href="edit_booking.php?id=<?php echo $row['id']; ?>"
                        class="icon-btn icon-btn-edit"
                        title="Edit booking"
                        aria-label="Edit booking"
                      >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M12 20h9"></path>
                          <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                        </svg>
                      </a>
                      <!-- ikon tong sampah untuk hapus -->
                      <a
                        href="hapus_booking.php?id=<?php echo $row['id']; ?>"
                        class="icon-btn icon-btn-delete"
                        title="Hapus booking"
                        aria-label="Hapus booking"
                        onclick="return confirm('Yakin ingin menghapus data booking ini?')"
                      >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                          <polyline points="3 6 5 6 21 6"></polyline>
                          <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                          <path d="M10 11v6"></path>
                          <path d="M14 11v6"></path>
                          <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                        </svg>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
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
