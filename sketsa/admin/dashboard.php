<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}
require '../../config/db.php';

$total_aspirasi = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi"))[0];
$total_menunggu = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi WHERE status='Menunggu'"))[0];
$total_proses   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi WHERE status='Proses'"))[0];
$total_selesai  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi WHERE status='Selesai'"))[0];

$terbaru = mysqli_query($conn, "
    SELECT a.*, ip.lokasi, ip.tanggal, s.nama, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN siswa s ON ip.nis = s.nis
    JOIN kategori k ON a.id_kategori = k.id_kategori
    ORDER BY ip.tanggal DESC LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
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

  <h3>Dashboard</h3>

  <table border="1" cellpadding="5">
    <tr>
      <td>Total Pengaduan: <b><?= $total_aspirasi ?></b></td>
      <td>Menunggu: <b><?= $total_menunggu ?></b></td>
      <td>Diproses: <b><?= $total_proses ?></b></td>
      <td>Selesai: <b><?= $total_selesai ?></b></td>
    </tr>
  </table>

  <br>
  <h4>Pengaduan Terbaru</h4>
  <table border="1" cellpadding="5">
    <thead>
      <tr>
        <th>Nama Siswa</th>
        <th>Kategori</th>
        <th>Lokasi</th>
        <th>Tanggal</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($terbaru)): ?>
      <tr>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
        <td><?= htmlspecialchars($row['lokasi']) ?></td>
        <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
        <td><?= $row['status'] ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</body>
</html>
