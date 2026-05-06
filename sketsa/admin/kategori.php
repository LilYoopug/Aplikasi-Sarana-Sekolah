<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php"); exit;
}
require '../../config/db.php';

$msg = '';

if (isset($_POST['tambah'])) {
    $ket = mysqli_real_escape_string($conn, $_POST['ket_kategori']);
    mysqli_query($conn, "INSERT INTO kategori (ket_kategori) VALUES ('$ket')");
    $msg = 'Kategori berhasil ditambahkan!';
}

if (isset($_POST['edit'])) {
    $id  = (int)$_POST['id_kategori'];
    $ket = mysqli_real_escape_string($conn, $_POST['ket_kategori']);
    mysqli_query($conn, "UPDATE kategori SET ket_kategori='$ket' WHERE id_kategori=$id");
    $msg = 'Kategori berhasil diupdate!';
}

if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori=" . (int)$_GET['hapus']);
    $msg = 'Kategori berhasil dihapus!';
}

$list = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Kategori - Admin</title>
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

  <h3>Kelola Kategori</h3>

  <?php if ($msg): ?>
    <p style="color:green"><?= $msg ?></p>
  <?php endif; ?>

  <h4>Tambah Kategori</h4>
  <form method="POST">
    <input type="text" name="ket_kategori" required>
    <button type="submit" name="tambah">Simpan</button>
  </form>

  <br>
  <h4>Daftar Kategori</h4>
  <table border="1" cellpadding="5">
    <thead>
      <tr><th>#</th><th>Kategori</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php $no = 1; while ($row = mysqli_fetch_assoc($list)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
        <td>
          <form method="POST" style="display:inline">
            <input type="hidden" name="id_kategori" value="<?= $row['id_kategori'] ?>">
            <input type="text" name="ket_kategori" value="<?= htmlspecialchars($row['ket_kategori']) ?>">
            <button type="submit" name="edit">Update</button>
          </form>
          <a href="?hapus=<?= $row['id_kategori'] ?>" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</body>
</html>
