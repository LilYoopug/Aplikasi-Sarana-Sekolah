<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php"); exit;
}
require '../../config/db.php';

$msg = '';

if (isset($_POST['tambah'])) {
    $nis   = (int)$_POST['nis'];
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $pass  = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $cek   = mysqli_prepare($conn, "SELECT nis FROM siswa WHERE nis=?");
    mysqli_stmt_bind_param($cek, 'i', $nis); mysqli_stmt_execute($cek); mysqli_stmt_store_result($cek);
    if (mysqli_stmt_num_rows($cek) > 0) {
        $msg = '<span style="color:red">NIS sudah terdaftar!</span>';
    } else {
        $ins = mysqli_prepare($conn, "INSERT INTO siswa (nis,nama,kelas,password) VALUES (?,?,?,?)");
        mysqli_stmt_bind_param($ins, 'isss', $nis, $nama, $kelas, $pass);
        mysqli_stmt_execute($ins);
        $msg = '<span style="color:green">Siswa berhasil ditambahkan!</span>';
    }
}

if (isset($_POST['edit'])) {
    $nis   = (int)$_POST['nis'];
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    if (!empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $upd  = mysqli_prepare($conn, "UPDATE siswa SET nama=?,kelas=?,password=? WHERE nis=?");
        mysqli_stmt_bind_param($upd, 'sssi', $nama, $kelas, $pass, $nis);
    } else {
        $upd = mysqli_prepare($conn, "UPDATE siswa SET nama=?,kelas=? WHERE nis=?");
        mysqli_stmt_bind_param($upd, 'ssi', $nama, $kelas, $nis);
    }
    mysqli_stmt_execute($upd);
    $msg = '<span style="color:green">Data siswa berhasil diupdate!</span>';
}

if (isset($_GET['hapus'])) {
    $nis = (int)$_GET['hapus'];
    $del = mysqli_prepare($conn, "DELETE FROM siswa WHERE nis=?");
    mysqli_stmt_bind_param($del, 'i', $nis); mysqli_stmt_execute($del);
    $msg = '<span style="color:green">Siswa berhasil dihapus!</span>';
}

$siswa_list = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Siswa - Admin</title>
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

  <h3>Kelola Siswa</h3>

  <?php if ($msg): ?><p><?= $msg ?></p><?php endif; ?>

  <h4>Tambah Siswa</h4>
  <form method="POST">
    NIS: <input type="number" name="nis" required>
    Nama: <input type="text" name="nama" required>
    Kelas: <input type="text" name="kelas" required>
    Password: <input type="password" name="password" required>
    <button type="submit" name="tambah">Simpan</button>
  </form>

  <br>
  <h4>Daftar Siswa</h4>
  Cari: <input type="text" id="cari" oninput="cariSiswa(this.value)" placeholder="Nama atau NIS...">
  <br><br>
  <table border="1" cellpadding="5" id="tabelSiswa">
    <thead>
      <tr><th>#</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php $no = 1; while ($row = mysqli_fetch_assoc($siswa_list)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nis'] ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['kelas']) ?></td>
        <td>
          <form method="POST" style="display:inline">
            <input type="hidden" name="nis" value="<?= $row['nis'] ?>">
            Nama: <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>">
            Kelas: <input type="text" name="kelas" value="<?= htmlspecialchars($row['kelas']) ?>">
            Pass baru: <input type="password" name="password" placeholder="kosongkan jika tidak diubah">
            <button type="submit" name="edit">Update</button>
          </form>
          <a href="?hapus=<?= $row['nis'] ?>" onclick="return confirm('Hapus siswa ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <script>
    function cariSiswa(q) {
      q = q.toLowerCase();
      document.querySelectorAll('#tabelSiswa tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    }
  </script>

</body>
</html>
