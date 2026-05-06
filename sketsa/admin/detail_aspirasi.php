<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php"); exit;
}
require '../../config/db.php';

$id  = (int)$_GET['id'];
$msg = '';

$aspirasi = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT a.*, ip.id_pelaporan, ip.lokasi, ip.ket, ip.tanggal, ip.foto, ip.nis, s.nama, s.kelas, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN siswa s ON ip.nis = s.nis
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE a.id_aspirasi = $id
"));

if (!$aspirasi) {
    echo '<p style="color:red">Data tidak ditemukan!</p>';
    exit;
}

if (isset($_POST['hapus'])) {
    $id_pelaporan = (int)$aspirasi['id_pelaporan'];
    mysqli_query($conn, "DELETE FROM aspirasi WHERE id_aspirasi=$id");
    mysqli_query($conn, "DELETE FROM input_aspirasi WHERE id_pelaporan=$id_pelaporan");
    header('Location: aspirasi.php?deleted=1');
    exit;
}

if (isset($_POST['update'])) {
    $status   = mysqli_real_escape_string($conn, $_POST['status']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);
    mysqli_query($conn, "UPDATE aspirasi SET status='$status', feedback='$feedback' WHERE id_aspirasi=$id");
    $msg = 'Aspirasi berhasil diupdate!';
    $aspirasi['status']   = $status;
    $aspirasi['feedback'] = $feedback;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Aspirasi - Admin</title>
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

  <h3>Detail Aspirasi</h3>

  <a href="aspirasi.php">← Kembali</a> |
  <form method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus?')">
    <button type="submit" name="hapus">Hapus</button>
  </form>

  <br><br>

  <?php if ($msg): ?>
    <p style="color:green"><?= $msg ?></p>
  <?php endif; ?>

  <h4>Informasi Aspirasi</h4>
  <table border="1" cellpadding="5">
    <tr><th>Nama Siswa</th><td><?= htmlspecialchars($aspirasi['nama']) ?></td></tr>
    <tr><th>NIS</th><td><?= $aspirasi['nis'] ?></td></tr>
    <tr><th>Kelas</th><td><?= htmlspecialchars($aspirasi['kelas']) ?></td></tr>
    <tr><th>Kategori</th><td><?= htmlspecialchars($aspirasi['ket_kategori']) ?></td></tr>
    <tr><th>Lokasi</th><td><?= htmlspecialchars($aspirasi['lokasi']) ?></td></tr>
    <tr><th>Keterangan</th><td><?= htmlspecialchars($aspirasi['ket']) ?></td></tr>
    <tr><th>Tanggal</th><td><?= date('d/m/Y H:i', strtotime($aspirasi['tanggal'])) ?></td></tr>
  </table>

  <?php if ($aspirasi['foto']): ?>
    <br><b>Foto Bukti:</b><br>
    <img src="../../uploads/<?= htmlspecialchars($aspirasi['foto']) ?>" width="300">
  <?php endif; ?>

  <br><br>
  <h4>Update Status &amp; Feedback</h4>
  <form method="POST">
    <label>Status:</label><br>
    <select name="status">
      <?php foreach (['Menunggu','Proses','Selesai','Tolak'] as $s): ?>
      <option value="<?= $s ?>" <?= $aspirasi['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
      <?php endforeach; ?>
    </select>
    <br><br>
    <label>Feedback:</label><br>
    <textarea name="feedback" rows="4" cols="50"><?= htmlspecialchars($aspirasi['feedback'] ?? '') ?></textarea>
    <br><br>
    <button type="submit" name="update">Simpan</button>
  </form>

</body>
</html>
