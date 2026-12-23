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
  <title>Jadwal Booking — Booking Lapangan</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <nav>
    <div class="nav-wrapper">
      <a href="index.php" class="logo">CiaSport</a>
      <div class="nav-links">
        <a href="index.php">Lapangan</a>
        <a href="jadwal.php" class="active">Jadwal Booking</a>
        <a href="booking.php">Booking Baru</a>
        <a href="admin.php">Admin</a>
      </div>
    </div>
  </nav>

  <main>
    <div class="card">
      <h1>Jadwal Booking Lapangan</h1>
      <p class="subtitle">Daftar seluruh pemesanan lapangan yang tercatat di database.</p>

      <div class="table-wrapper">
        <table>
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
              // atur warna badge status dengan if-else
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
                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_lapangan']); ?></td>
                <td><?php echo htmlspecialchars($row['tgl_booking']); ?></td>
                <td><?php echo substr($row['jam_mulai'], 0, 5); ?></td>
                <td><?php echo $row['durasi'] . " jam"; ?></td>
                <td><?php echo $total_format; ?></td>
                <td>
                  <span class="status <?php echo $class_status; ?>">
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
</body>
</html>
