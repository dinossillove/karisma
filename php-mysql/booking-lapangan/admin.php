<?php
session_start();
include 'koneksi.php';

// fitur pencarian opsional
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
  <title>Admin Booking — Manajemen CRUD</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <nav>
    <div class="nav-wrapper">
      <a href="index.php" class="logo">CiaSport</a>
      <div class="nav-links">
        <a href="index.php">Lapangan</a>
        <a href="jadwal.php">Jadwal Booking</a>
        <a href="booking.php">Booking Baru</a>
        <a href="admin.php" class="active">Admin</a>
      </div>
    </div>
  </nav>

  <main>
    <div class="card">
      <h1>Admin — Manajemen Booking</h1>
      <p class="subtitle">Kelola, ubah status, cari, dan hapus data pemesanan lapangan.</p>

      <?php if (isset($_SESSION['pesan'])) : ?>
        <div class="alert alert-success">
          <?php
          echo htmlspecialchars($_SESSION['pesan']);
          unset($_SESSION['pesan']);
          ?>
        </div>
      <?php endif; ?>

      <form action="admin.php" method="get" class="search-form">
        <input
          type="text"
          name="cari"
          placeholder="Cari nama pemesan atau nama lapangan..."
          value="<?php echo htmlspecialchars($cari); ?>"
        />
        <button type="submit" class="btn">Cari</button>
        <?php if ($cari !== '') : ?>
          <a href="admin.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
      </form>

      <div class="table-wrapper">
        <table>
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
                  <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                  <td><?php echo htmlspecialchars($row['nama_lapangan']); ?></td>
                  <td><?php echo htmlspecialchars($row['tgl_booking']); ?></td>
                  <td><?php echo substr($row['jam_mulai'], 0, 5); ?></td>
                  <td><?php echo $row['durasi']; ?> jam</td>
                  <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                  <td>
                    <span class="status <?php echo $class_status; ?>">
                      <?php echo htmlspecialchars($status); ?>
                    </span>
                  </td>
                  <td>
                    <div class="action-links">
                      <a href="edit_booking.php?id=<?php echo $row['id']; ?>" class="btn btn-small btn-edit">Edit</a>
                      <a
                        href="hapus_booking.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-small btn-hapus"
                        onclick="return confirm('Yakin ingin menghapus data booking ini?')"
                      >Hapus</a>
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
</body>
</html>
