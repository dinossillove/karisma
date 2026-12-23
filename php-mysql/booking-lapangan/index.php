<?php
include 'koneksi.php';

// ambil semua data lapangan
$query = mysqli_query($conn, "select * from lapangan order by id asc");
$daftar_lapangan = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar Lapangan — Booking Lapangan</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <nav>
    <div class="nav-wrapper">
      <a href="index.php" class="logo">CiaSport</a>
      <div class="nav-links">
        <a href="index.php" class="active">Lapangan</a>
        <a href="jadwal.php">Jadwal Booking</a>
        <a href="booking.php">Booking Baru</a>
        <a href="admin.php">Admin</a>
      </div>
    </div>
  </nav>

  <main>
    <div class="card">
      <h1>Daftar Lapangan</h1>
      <p class="subtitle">Pilihan lapangan olahraga yang tersedia untuk dibooking.</p>

      <div class="table-wrapper">
        <table>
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
                <td><?php echo htmlspecialchars($lap['nama_lapangan']); ?></td>
                <td><?php echo htmlspecialchars($lap['lokasi']); ?></td>
                <td><?php echo $harga_format; ?></td>
                <td>
                  <a href="booking.php?lapangan_id=<?php echo $lap['id']; ?>" class="btn btn-small">Booking</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>
</html>
