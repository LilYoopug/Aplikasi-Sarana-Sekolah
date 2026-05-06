<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php"); exit;
}
require '../../config/db.php';

$where = "WHERE 1=1";
if (!empty($_GET['tanggal']))     $where .= " AND DATE(ip.tanggal) = '" . mysqli_real_escape_string($conn, $_GET['tanggal']) . "'";
if (!empty($_GET['bulan']))       $where .= " AND DATE_FORMAT(ip.tanggal, '%Y-%m') = '" . mysqli_real_escape_string($conn, $_GET['bulan']) . "'";
if (!empty($_GET['nis']))         $where .= " AND ip.nis = " . (int)$_GET['nis'];
if (!empty($_GET['id_kategori'])) $where .= " AND a.id_kategori = " . (int)$_GET['id_kategori'];

$aspirasi      = mysqli_query($conn, "SELECT a.*, ip.lokasi, ip.tanggal, s.nama, s.kelas, k.ket_kategori FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan JOIN siswa s ON ip.nis=s.nis JOIN kategori k ON a.id_kategori=k.id_kategori $where ORDER BY ip.tanggal DESC");
$siswa_list    = mysqli_query($conn, "SELECT nis, nama FROM siswa ORDER BY nama");
$kategori_list = mysqli_query($conn, "SELECT * FROM kategori ORDER BY ket_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>List Aspirasi - Admin</title>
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

  <h3>List Aspirasi</h3>

  <?php if (isset($_GET['deleted'])): ?>
    <p style="color:green">Aspirasi berhasil dihapus!</p>
  <?php endif; ?>

  <form method="GET">
    Per Tanggal: <input type="date" name="tanggal" value="<?= $_GET['tanggal'] ?? '' ?>">
    Per Bulan: <input type="month" name="bulan" value="<?= $_GET['bulan'] ?? '' ?>">
    Siswa:
    <select name="nis">
      <option value="">-- Semua Siswa --</option>
      <?php while ($s = mysqli_fetch_assoc($siswa_list)): ?>
      <option value="<?= $s['nis'] ?>" <?= (isset($_GET['nis']) && $_GET['nis'] == $s['nis']) ? 'selected' : '' ?>>
        <?= htmlspecialchars($s['nama']) ?>
      </option>
      <?php endwhile; ?>
    </select>
    Kategori:
    <select name="id_kategori">
      <option value="">-- Semua Kategori --</option>
      <?php while ($k = mysqli_fetch_assoc($kategori_list)): ?>
      <option value="<?= $k['id_kategori'] ?>" <?= (isset($_GET['id_kategori']) && $_GET['id_kategori'] == $k['id_kategori']) ? 'selected' : '' ?>>
        <?= htmlspecialchars($k['ket_kategori']) ?>
      </option>
      <?php endwhile; ?>
    </select>
    <button type="submit">Filter</button>
    <a href="aspirasi.php">Reset</a>
  </form>

  <br>
  <table border="1" cellpadding="5">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Siswa</th>
        <th>Kelas</th>
        <th>Kategori</th>
        <th>Lokasi</th>
        <th>Tanggal</th>
        <th>Status</th>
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
        <td><?= $row['status'] ?></td>
        <td>
          <a href="detail_aspirasi.php?id=<?= $row['id_aspirasi'] ?>">Lihat</a> |
          <form method="POST" action="detail_aspirasi.php?id=<?= $row['id_aspirasi'] ?>" style="display:inline" onsubmit="return confirm('Hapus aspirasi ini?')">
            <button type="submit" name="hapus">Hapus</button>
          </form>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</body>
</html>
