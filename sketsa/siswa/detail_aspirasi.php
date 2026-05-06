<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../index.php"); exit;
}
require '../../config/db.php';

$nis = $_SESSION['nis'];
$id  = (int)$_GET['id'];

$aspirasi = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT a.*, ip.lokasi, ip.ket, ip.tanggal, ip.foto, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE a.id_aspirasi = $id AND ip.nis = $nis
"));

if (!$aspirasi) {
    echo '<p style="color:red">Data tidak ditemukan.</p><a href="histori.php">Kembali</a>';
    exit;
}

$progress = ['Menunggu' => 10, 'Proses' => 55, 'Selesai' => 100, 'Tolak' => 100];
$pct = $progress[$aspirasi['status']] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Laporan - Siswa</title>
</head>
<body>

  <b><?= htmlspecialchars($_SESSION['nama']) ?></b> |
  <a href="dashboard.php">Dashboard</a> |
  <a href="submit_aspirasi.php">Buat Laporan</a> |
  <a href="histori.php">Riwayat</a> |
  <a href="../logout.php">Logout</a>

  <hr>

  <a href="histori.php">← Kembali</a>

  <h3>Detail Laporan</h3>

  <b>Status:</b> <?= $aspirasi['status'] ?><br>
  <progress value="<?= $pct ?>" max="100"></progress> <?= $pct ?>%

  <br><br>
  <table border="1" cellpadding="5">
    <tr><th>Kategori</th><td><?= htmlspecialchars($aspirasi['ket_kategori']) ?></td></tr>
    <tr><th>Lokasi</th><td><?= htmlspecialchars($aspirasi['lokasi']) ?></td></tr>
    <tr><th>Tanggal</th><td><?= date('d F Y, H:i', strtotime($aspirasi['tanggal'])) ?></td></tr>
    <tr><th>Keterangan</th><td><?= nl2br(htmlspecialchars($aspirasi['ket'])) ?></td></tr>
  </table>

  <?php if ($aspirasi['foto']): ?>
    <br><b>Foto Bukti:</b><br>
    <img src="../../uploads/<?= htmlspecialchars($aspirasi['foto']) ?>" width="300">
  <?php endif; ?>

  <br><br>
  <h4>Tanggapan Admin</h4>
  <?php if ($aspirasi['feedback']): ?>
    <p><?= nl2br(htmlspecialchars($aspirasi['feedback'])) ?></p>
  <?php else: ?>
    <p>Belum ada tanggapan.</p>
  <?php endif; ?>

</body>
</html>
