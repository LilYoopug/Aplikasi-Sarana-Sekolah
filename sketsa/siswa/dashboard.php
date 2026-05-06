<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.php"); exit;
}
require '../../config/db.php';

$nis      = $_SESSION['nis'];
$total    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM input_aspirasi WHERE nis=$nis"))[0];
$menunggu = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan WHERE ip.nis=$nis AND a.status='Menunggu'"))[0];
$proses   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan WHERE ip.nis=$nis AND a.status='Proses'"))[0];
$selesai  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan WHERE ip.nis=$nis AND a.status='Selesai'"))[0];
$tolak    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan WHERE ip.nis=$nis AND a.status='Tolak'"))[0];

$terbaru = mysqli_query($conn, "
    SELECT a.*, ip.lokasi, ip.tanggal, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE ip.nis = $nis
    ORDER BY ip.tanggal DESC LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Siswa</title>
</head>
<body>

  <b><?= htmlspecialchars($_SESSION['nama']) ?></b> |
  <a href="dashboard.php">Dashboard</a> |
  <a href="submit_aspirasi.php">Buat Laporan</a> |
  <a href="histori.php">Riwayat</a> |
  <a href="../logout.php">Logout</a>

  <hr>

  <h3>Halo, <?= htmlspecialchars(explode(' ', $_SESSION['nama'])[0]) ?> 👋</h3>
  <p><?= date('l, d F Y') ?></p>

  <table border="1" cellpadding="5">
    <tr>
      <td>Total: <b><?= $total ?></b></td>
      <td>Menunggu: <b><?= $menunggu ?></b></td>
      <td>Diproses: <b><?= $proses ?></b></td>
      <td>Selesai: <b><?= $selesai ?></b></td>
      <td>Ditolak: <b><?= $tolak ?></b></td>
    </tr>
  </table>

  <br>
  <h4>Laporan Terbaru</h4>

  <?php $has = false; while ($row = mysqli_fetch_assoc($terbaru)): $has = true; ?>
    <a href="detail_aspirasi.php?id=<?= $row['id_aspirasi'] ?>">
      <b><?= htmlspecialchars($row['ket_kategori']) ?></b> —
      <?= htmlspecialchars($row['lokasi']) ?> —
      <?= date('d M Y', strtotime($row['tanggal'])) ?> —
      <i><?= $row['status'] ?></i>
      <?= $row['feedback'] ? '— Ada feedback' : '' ?>
    </a><br>
  <?php endwhile; ?>

  <?php if (!$has): ?>
    <p>Belum ada laporan. <a href="submit_aspirasi.php">Buat laporan pertama</a></p>
  <?php endif; ?>

  <br>
  <h4>Aksi Cepat</h4>
  <a href="submit_aspirasi.php">+ Buat Laporan</a> |
  <a href="histori.php">Riwayat Laporan</a> |
  <a href="../logout.php">Keluar</a>

</body>
</html>
