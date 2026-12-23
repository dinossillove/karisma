<?php
date_default_timezone_set('Asia/Jakarta');
session_start();
include 'koneksi.php';

// ambil daftar lapangan untuk dropdown
$query = mysqli_query($conn, "select * from lapangan order by nama_lapangan asc");
$daftar_lapangan = mysqli_fetch_all($query, MYSQLI_ASSOC);

$selected_lapangan = isset($_GET['lapangan_id']) ? (int) $_GET['lapangan_id'] : 0;
$hari_ini    = date('Y-m-d');
$akhir_tahun = date('Y') . '-12-31';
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
  <nav class="site-nav">
    <div class="wrap nav-inner">
      <a href="index.php" class="brand-link">
        <img src="images/ciasport-logo.png" alt="CiaSport" class="brand-logo" />
      </a>
      <div class="nav-links">
        <a href="index.php">Lapangan</a>
        <a href="jadwal.php">Jadwal</a>
        <a href="booking.php" class="active">Booking</a>
        <a href="admin.php">Admin</a>
      </div>
    </div>
  </nav>

  <!-- Band Pink: Banner -->
  <div class="band-pink">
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

        <form action="proses_booking.php" method="post" novalidate>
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
              <label for="no_hp">No. HP (10–13 angka)</label>
              <input
                type="tel"
                id="no_hp"
                name="no_hp"
                inputmode="numeric"
                pattern="[0-9]{10,13}"
                minlength="10"
                maxlength="13"
                placeholder="081234567890"
                title="Masukkan 10 sampai 13 digit angka saja"
                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                required
              />
            </div>

            <div class="form-group">
              <label for="email">Email (@gmail.com)</label>
              <input
                type="email"
                id="email"
                name="email"
                pattern="[a-zA-Z0-9._%+\-]+@gmail\.com"
                placeholder="nama@gmail.com"
                title="Gunakan alamat email yang berakhiran @gmail.com"
                required
              />
            </div>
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
                value="<?php echo $hari_ini; ?>"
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
                required
              />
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
