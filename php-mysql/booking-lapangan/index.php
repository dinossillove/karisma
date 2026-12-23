<?php
include 'koneksi.php';

// ambil semua data lapangan dari database
$query = mysqli_query($conn, "select * from lapangan order by id asc");
$daftar_lapangan = mysqli_fetch_all($query, MYSQLI_ASSOC);

// foto masing-masing lapangan untuk bento grid
$foto_lapangan = [
    'images/futsal.jpg',
    'images/badminton.jpg',
    'images/padel.jpg',
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CiaSport — Booking Lapangan Olahraga</title>
  <link rel="icon" type="image/png" href="images/ciasport-logo.png" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <!-- Navbar Kotak Panjang Penuh -->
  <nav class="site-nav">
    <div class="wrap nav-inner">
      <a href="index.php" class="brand-link">
        <img src="images/ciasport-logo.png" alt="CiaSport" class="brand-logo" />
      </a>
      <div class="nav-links">
        <a href="index.php" class="active">Lapangan</a>
        <a href="jadwal.php">Jadwal</a>
        <a href="booking.php">Booking</a>
        <a href="admin.php">Admin</a>
      </div>
    </div>
  </nav>

  <!-- Band 1: Pink Full Selayar — Hero Penyambutan -->
  <div class="band-pink">
    <header class="hero-section">
      <div class="wrap">
        <p class="hero-eyebrow">Malang Sports &amp; Wellness Club</p>
        <h1 class="hero-display">Welcome to CiaSport</h1>
        <p class="hero-sub">
          Tempat main futsal, badminton, sampai padel yang nyaman. Cek lapangan
          favoritmu di bawah dan pesan jadwal main dalam hitungan detik.
        </p>
        <div class="hero-actions">
          <a href="#pilihan-lapangan" class="btn-primary">Lihat Lapangan</a>
          <a href="booking.php" class="btn-outline">Booking Sekarang</a>
        </div>
      </div>
    </header>
  </div>

  <!-- Band 2: Putih — Bento Grid Foto Lapangan -->
  <section class="band-white section-block" id="pilihan-lapangan">
    <div class="wrap">
      <div class="section-head">
        <div>
          <p class="section-kicker">Venue Kami</p>
          <h2 class="section-title">Pilihan Lapangan</h2>
        </div>
        <a href="jadwal.php" class="btn-link">Lihat jadwal tersedia</a>
      </div>

      <div class="bento-grid">
        <?php foreach ($daftar_lapangan as $index => $lap) :
          $foto = $foto_lapangan[$index] ?? 'images/futsal.jpg';
          $kelas_bento = ($index === 0) ? 'bento-card bento-large' : 'bento-card';
        ?>
          <article class="<?php echo $kelas_bento; ?>">
            <img src="<?php echo $foto; ?>" alt="<?php echo htmlspecialchars($lap['nama_lapangan']); ?>" />
            <div class="bento-overlay">
              <div>
                <h3 class="bento-name"><?php echo htmlspecialchars($lap['nama_lapangan']); ?></h3>
                <p class="bento-loc"><?php echo htmlspecialchars($lap['lokasi']); ?></p>
                <p class="bento-price">Rp <?php echo number_format($lap['harga_per_jam'], 0, ',', '.'); ?> / jam</p>
              </div>
              <a href="booking.php?lapangan_id=<?php echo $lap['id']; ?>" class="bento-cta">Booking</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Band 3: Pink Lembut — Tabel Daftar Tarif Lapangan -->
  <section class="band-soft-pink section-block">
    <div class="wrap">
      <div class="section-head">
        <div>
          <p class="section-kicker">Daftar Harga</p>
          <h2 class="section-title">Ringkasan Tarif</h2>
        </div>
      </div>

      <div class="table-scroll">
        <table class="clean-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Lapangan</th>
              <th>Lokasi</th>
              <th>Harga / Jam</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            foreach ($daftar_lapangan as $lap) :
              $harga_format = "Rp " . number_format($lap['harga_per_jam'], 0, ',', '.');
            ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><strong><?php echo htmlspecialchars($lap['nama_lapangan']); ?></strong></td>
                <td><?php echo htmlspecialchars($lap['lokasi']); ?></td>
                <td><?php echo $harga_format; ?></td>
                <td>
                  <a href="booking.php?lapangan_id=<?php echo $lap['id']; ?>" class="btn-link">Pesan sekarang</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Band 4: Putih — Footer -->
  <footer class="band-white site-footer">
    <div class="wrap footer-inner">
      <img src="images/ciasport-logo.png" alt="CiaSport" class="footer-logo" />
      <p class="footer-copy">© 2026 CiaSport — Sistem Booking Lapangan (PHP &amp; MySQL)</p>
    </div>
  </footer>
</body>
</html>
