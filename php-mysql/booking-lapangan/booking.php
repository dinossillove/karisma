<?php
session_start();
include 'koneksi.php';

// ambil daftar lapangan untuk dropdown
$query = mysqli_query($conn, "select * from lapangan order by nama_lapangan asc");
$daftar_lapangan = mysqli_fetch_all($query, MYSQLI_ASSOC);

$selected_lapangan = isset($_GET['lapangan_id']) ? (int) $_GET['lapangan_id'] : 0;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Booking Lapangan — CiaSport</title>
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
          <a href="booking.php" class="active">Booking</a>
          <a href="admin.php">Admin</a>
        </div>
      </div>
    </nav>

    <header class="page-banner">
      <div class="wrap">
        <h1 class="banner-title">Booking Lapangan</h1>
        <p class="banner-desc">Isi detail jadwal bermain kamu di bawah ini.</p>
      </div>
    </header>
  </div>

  <!-- Band Putih: Form Booking -->
  <main class="band-white section-block">
    <div class="wrap">
      <div class="form-container">
        <?php if (isset($_SESSION['pesan'])) : ?>
          <div class="notice notice-success">
            <?php
            echo htmlspecialchars($_SESSION['pesan']);
            unset($_SESSION['pesan']);
            ?>
          </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])) : ?>
          <div class="notice notice-error">
            <?php
            echo htmlspecialchars($_SESSION['error']);
            unset($_SESSION['error']);
            ?>
          </div>
        <?php endif; ?>

        <form action="proses_booking.php" method="post">
          <div class="form-group">
            <label for="lapangan_id">Pilih Lapangan</label>
            <select id="lapangan_id" name="lapangan_id" required>
              <option value="">-- Pilih Lapangan --</option>
              <?php foreach ($daftar_lapangan as $lap) : ?>
                <option
                  value="<?php echo $lap['id']; ?>"
                  <?php echo ($selected_lapangan == $lap['id']) ? 'selected' : ''; ?>
                >
                  <?php echo htmlspecialchars($lap['nama_lapangan']) . " — Rp " . number_format($lap['harga_per_jam'], 0, ',', '.') . "/jam"; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required />
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="no_hp">No. HP</label>
              <input type="text" id="no_hp" name="no_hp" placeholder="0812xxxxxxxx" required />
            </div>

            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" placeholder="nama@email.com" required />
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="tgl_booking">Tanggal Booking</label>
              <input type="date" id="tgl_booking" name="tgl_booking" required />
            </div>

            <div class="form-group">
              <label for="jam_mulai">Jam Mulai</label>
              <input type="time" id="jam_mulai" name="jam_mulai" required />
            </div>

            <div class="form-group">
              <label for="durasi">Durasi (Jam)</label>
              <input type="number" id="durasi" name="durasi" min="1" max="8" value="1" required />
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-primary">Kirim Booking</button>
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
