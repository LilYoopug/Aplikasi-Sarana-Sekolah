<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php"); exit;
}
require '../../config/db.php';

$aspirasi = mysqli_query($conn, "
    SELECT a.*, ip.lokasi, ip.tanggal, s.nama, s.kelas, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN siswa s ON ip.nis = s.nis
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE a.status = 'Selesai'
    ORDER BY ip.tanggal DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Histori Aspirasi - Admin</title>
</head>
<body>

  <b>Admin: <?= $_SESSION['username'] ?></b> |
  <a href="dashboard.php">Dashboard</a> |
  <a href="aspirasi.php">Aspirasi</a> |
  <a href="siswa.php">Data Siswa</a> |
  <a href="kategori.php">Kategori</a> |
  <a href="histori.php">Histori</a> |
  <a href="../logout.php">Logout</a>

  <hr>

  <h3>Histori Aspirasi (Selesai)</h3>

  <table border="1" cellpadding="5">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Siswa</th>
        <th>Kelas</th>
        <th>Kategori</th>
        <th>Lokasi</th>
        <th>Tanggal</th>
        <th>Feedback</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; while ($row = mysqli_fetch_assoc($aspirasi)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['kelas']) ?></td>
        <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
        <td><?= htmlspecialchars($row['lokasi']) ?></td>
        <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
        <td><?= $row['feedback'] ? 'Ada' : 'Belum' ?></td>
        <td><a href="detail_aspirasi.php?id=<?= $row['id_aspirasi'] ?>">Lihat</a></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</body>
</html>
