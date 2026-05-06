<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../index.php"); exit;
}
require '../../config/db.php';

$nis     = $_SESSION['nis'];
$aspirasi = mysqli_query($conn, "
    SELECT a.*, ip.lokasi, ip.tanggal, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE ip.nis = $nis
    ORDER BY ip.tanggal DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Laporan - Siswa</title>
</head>
<body>

  <b><?= htmlspecialchars($_SESSION['nama']) ?></b> |
  <a href="dashboard.php">Dashboard</a> |
  <a href="submit_aspirasi.php">Buat Laporan</a> |
  <a href="histori.php">Riwayat</a> |
  <a href="../logout.php">Logout</a>

  <hr>

  <h3>Riwayat Laporan</h3>

  <?php $has = false; while ($row = mysqli_fetch_assoc($aspirasi)): $has = true; ?>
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

</body>
</html>
